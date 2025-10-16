<?php

namespace App\Services\Public;

use Exception;
use Carbon\Carbon;
use App\Models\Event;
use Ramsey\Uuid\Uuid;
use App\Models\Country;
use App\Models\Participant;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\EventVoucher;
use App\Traits\HasBasicCrud;
use App\Jobs\SendPaymentEmail;
use App\Models\ChannelSetting;
use App\Traits\HasFormatPhone;
use App\Models\EventTransaction;
use App\Models\LimitTransaction;
use App\Models\GuestPersonalToken;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\EventVoucherSession;
use App\Models\SessionPromotionView;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Http;
use App\Jobs\SendInvoiceTransactionEventEmail;
use App\Traits\HasRandomCodeAndPriceCalculator;

/**
 * Class PublicEventTransactionService.
 */
class PublicEventTransactionService
{
    use HasHttpResponse, HasBasicCrud, HasRandomCodeAndPriceCalculator, HasFormatPhone;

    protected $model;

    protected $eventTransactionModel;

    protected $event;

    protected $sessionPromotionView;

    protected $transaction;

    public function __construct(Event $event, Participant $participant, EventTransaction $eventTransaction, SessionPromotionView $sessionPromotionView, Transaction $transaction)
    {
        $this->model = $participant;

        $this->eventTransactionModel = $eventTransaction;

        $this->event = $event;

        $this->sessionPromotionView = $sessionPromotionView;

        $this->transaction = $transaction;
    }

    /**
     * Create ticket with improved logic from old version
     */
    public function createTicket(array $data, string $slug)
    {
        try {
            DB::beginTransaction();

            $event = $this->validateAndGetEvent($slug);
            $userContext = $this->prepareUserContext();
            $sessionsData = $this->validateSessionsAvailability($data['sessions'], $event);

            $existingEventTransaction = $this->smartCleanupTransactions($event->id, $userContext, $sessionsData);
            $eventTransaction = $existingEventTransaction ?: $this->createEventTransaction($event, $userContext);

            $participants = $this->createParticipantsFromSessions($sessionsData, $event, $eventTransaction, $userContext);
            $this->updateEventTransactionTotals($eventTransaction, $participants);

            DB::commit();

            return $eventTransaction;
        } catch (Exception $e) {
            DB::rollBack();
            abort(500, 'Failed to create ticket: ' . $e->getMessage());
        }
    }

    /**
     * Get all participants for current user/guest in specific event
     */
    public function getAllParticipant(string $slug)
    {
        try {
            $event = $this->validateAndGetEvent($slug);
            $userContext = $this->prepareUserContext();

            // Get event transaction for current user/guest
            $eventTransaction = $this->findEventTransactionForUser($event, $userContext);
            $this->getEventTransactionByUuid($slug, $eventTransaction->uuid);

            if (!$eventTransaction) {
                return [
                    'event_transaction' => null,
                    'participants' => collect()
                ];
            }

            // Load participants with relationships
            $eventTransaction->load([
                'participants' => function ($query) use ($userContext) {
                    $query->with(['sessionPromotionView', 'session', 'classes'])
                        ->when($userContext['user_id'], function ($q) use ($userContext) {
                            return $q->where('user_id', $userContext['user_id']);
                        })
                        ->when($userContext['guest_token'], function ($q) use ($userContext) {
                            return $q->where('guest_token', $userContext['guest_token']);
                        })
                        ->orderBy('created_at', 'asc');
                }
            ]);

            return [
                'event_transaction' => $eventTransaction,
                'participants' => $eventTransaction->participants
            ];
        } catch (Exception $e) {
            abort(404, 'Failed to get participants: ' . $e->getMessage());
        }
    }

    /**
     * Update participant details
     */
    public function updateParticipantDetails(array $data, string $slug, string $uuid)
    {
        try {
            DB::beginTransaction();

            $event = $this->validateAndGetEvent($slug);
            $eventTransaction = $this->getEventTransactionByUuid($slug, $uuid);
            $userContext = $this->prepareUserContext();

            // Validate that event transaction belongs to current user/guest
            $this->validateEventTransactionOwnership($eventTransaction, $userContext);

            // Update is_group if provided
            if (isset($data['is_group'])) {
                $eventTransaction->update(['is_group' => $data['is_group']]);

                // Update all participants is_group
                $this->model->where('event_transaction_id', $eventTransaction->id)
                    ->update(['is_group' => $data['is_group']]);

                if ($data['is_group']) {
                    // Group mode: Apply single participant data to all participants
                    $this->updateParticipantsAsGroup($data['participants'][0], $event, $eventTransaction, $userContext);
                } else {
                    // Individual mode: Update each participant with their specific data
                    $this->updateParticipantsIndividually($data['participants'], $event, $eventTransaction, $userContext);
                }
            } else {
                // If is_group not provided, assume individual update
                $this->updateParticipantsIndividually($data['participants'], $event, $eventTransaction, $userContext);
            }

            DB::commit();

            return $this->getEventTransactionByUuid($slug, $uuid);
        } catch (Exception $e) {
            DB::rollBack();

            abort(500, 'Failed to create participants: ' . $e->getMessage());
        }
    }

    /**
     * Get event transaction by UUID and recalculate totals
     */
    public function getEventTransactionByUuid(string $slug, string $uuid): EventTransaction
    {
        $eventTransaction = $this->eventTransactionModel->with('participants')->whereHas('event', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->where('uuid', $uuid)->where('is_checkout', false)->first();
        $this->handleResourceNotExist($eventTransaction);

        $this->recalculateEventTransactionTotals($eventTransaction);

        return $eventTransaction->fresh();
    }

    /**
     * Redeem voucher for event transaction
     */
    public function redeemVoucher(string $uuid, string $voucherCode, string $slug): EventTransaction
    {
        return DB::transaction(function () use ($uuid, $voucherCode, $slug) {
            $event = $this->validateAndGetEvent($slug);
            $eventTransaction = $this->getEventTransactionByUuid($slug, $uuid);

            // Check if event transaction is valid for voucher redemption
            $this->checkEventTransactionValidity($eventTransaction, $event, true);

            $voucher = EventVoucher::where('event_id', $event->id)
                ->whereRaw('BINARY code = ?', [$voucherCode])
                ->lockForUpdate()
                ->first();
            $this->handleResourceNotExist($voucher, 'Voucher code not found or does not match this event');

            // Get participants count for validation
            $participantsCount = $this->getParticipantsCount($eventTransaction->id);

            // Validate voucher constraints
            $this->validateVoucher($voucher, $participantsCount);

            // Get all participants for this transaction
            $participants = $this->model->where('event_transaction_id', $eventTransaction->id)->get();
            $this->handleErrorCondition($participants->isEmpty(), 'No participants found for this transaction');

            // Find eligible participants based on voucher sessions
            $eligibleParticipants = [];
            $totalEligiblePrice = 0;

            foreach ($participants as $participant) {
                $voucherSession = EventVoucherSession::where('event_voucher_id', $voucher->id)
                    ->where('session_id', $participant->session_id)
                    ->first();

                if ($voucherSession) {
                    $eligibleParticipants[] = $participant;

                    // Calculate eligible price (base price without voucher)
                    $totalEligiblePrice += $participant->price;
                }
            }

            if (empty($eligibleParticipants)) {
                throw new Exception('No eligible participants found for this voucher. Please check if voucher applies to your selected sessions.');
            }

            if ($totalEligiblePrice <= 0) {
                throw new Exception('Invalid eligible price calculation for voucher application');
            }

            // Calculate total promo amount
            [$totalPromo] = $this->calculatePromo($totalEligiblePrice, $voucher);

            if ($totalPromo <= 0) {
                throw new Exception('No discount can be applied with this voucher');
            }

            // Apply promo to eligible participants proportionally
            foreach ($eligibleParticipants as $participant) {
                $basePrice = $participant->price;
                $participantPromo = ($basePrice / $totalEligiblePrice) * $totalPromo;

                // Round to avoid rounding point precision issues
                $participantPromo = round($participantPromo, 2);

                // Calculate price after voucher
                $priceAfterVoucher = $basePrice - $participantPromo;

                // Recalculate tax and fee based on price after voucher
                $totalParticipants = $participants->count();
                $taxAndFee = $this->calculateTaxAndFee($event, $priceAfterVoucher, $totalParticipants);

                // Calculate final total: (price - voucher) + tax + service
                $newTotal = $priceAfterVoucher + $taxAndFee['tax_value'] + ($event->is_mdr_customer ? $taxAndFee['fee_value'] : 0);

                $participant->update([
                    'voucher_name' => $voucher->name,
                    'voucher' => $participantPromo,
                    'tax_value' => $taxAndFee['tax_value'],
                    'fee' => $taxAndFee['fee_value'],
                    'total' => round($newTotal, 2),
                    'event_voucher_id' => $voucher->id,
                ]);
            }

            // Update event transaction totals
            $eventTransaction->update([
                'voucher_name' => $voucher->name,
                'event_voucher_id' => $voucher->id,
                'promo' => $totalPromo,
                'is_voucher' => true,
            ]);

            // Recalculate transaction totals to ensure consistency
            $this->updateEventTransactionTotals($eventTransaction, $participants);

            return $eventTransaction->fresh();
        });
    }

    /**
     * Remove voucher from event transaction
     */
    public function removeVoucher(string $uuid, string $slug): EventTransaction
    {
        return DB::transaction(function () use ($uuid, $slug) {
            // Validate event and get event transaction
            $event = $this->validateAndGetEvent($slug);
            $eventTransaction = $this->getEventTransactionByUuid($slug, $uuid);
            $userContext = $this->prepareUserContext();

            // Validate ownership
            $this->validateEventTransactionOwnership($eventTransaction, $userContext);

            if (!$eventTransaction->is_voucher || !$eventTransaction->event_voucher_id) {
                throw new Exception('No voucher applied to this transaction');
            }

            // Get voucher to restore quota
            $voucher = EventVoucher::find($eventTransaction->event_voucher_id);
            $participantsCount = $this->getParticipantsCount($eventTransaction->id);

            // Remove voucher from participants
            $participants = $this->model->where('event_transaction_id', $eventTransaction->id)->get();

            foreach ($participants as $participant) {
                if ($participant->event_voucher_id) {
                    // Restore original price (before voucher)
                    $originalPrice = $participant->price_before_promo ?? $participant->price;

                    // Recalculate tax and fee based on original price
                    $totalParticipants = $participants->count();
                    $taxAndFee = $this->calculateTaxAndFee($event, $originalPrice, $totalParticipants);

                    // Calculate total: price + tax + service (no voucher)
                    $originalTotal = $originalPrice + $taxAndFee['tax_value'] + ($event->is_mdr_customer ? $taxAndFee['fee_value'] : 0);

                    $participant->update([
                        'voucher_name' => null,
                        'voucher' => 0,
                        'tax_value' => $taxAndFee['tax_value'],
                        'fee' => $taxAndFee['fee_value'],
                        'total' => round($originalTotal, 2),
                        'event_voucher_id' => null,
                    ]);
                }
            }            // Remove voucher from event transaction
            $eventTransaction->update([
                'voucher_name' => null,
                'event_voucher_id' => null,
                'total_voucher' => 0,
                'is_voucher' => false,
            ]);

            // Restore voucher quota if voucher still exists
            if ($voucher) {
                $voucher->increment('quota', $participantsCount);
            }

            // Recalculate transaction totals
            $this->recalculateEventTransactionTotals($eventTransaction);

            return $eventTransaction->fresh();
        });
    }

    /**
     * Process event group transaction and handle payment
     */
    public function eventGroupTransaction(string $slug, string $uuid, array $data): array
    {
        try {
            DB::beginTransaction();

            // Validate event and transaction
            $event = $this->validateAndGetEvent($slug);
            $eventTransaction = $this->getEventTransactionByUuid($slug, $uuid);
            $userContext = $this->prepareUserContext();

            // Validate ownership and transaction state
            $this->validateEventTransactionOwnership($eventTransaction, $userContext);
            $this->checkEventTransactionValidity($eventTransaction, $event, false);

            // Get participants for this transaction
            $participants = $this->getParticipantsForTransaction($eventTransaction);
            $this->validateParticipantsData($participants);

            // Handle free transaction
            if (round($eventTransaction->total) == 0) {
                $transaction = $this->createFreeTransaction($eventTransaction, $event, $userContext['user_id']);
                $this->finalizeTransaction($eventTransaction, $participants);

                DB::commit();

                $this->sendNotificationEmails($eventTransaction, $participants);
                return [
                    'url' => $transaction->url
                ];
            }

            // Handle paid transaction with payment gateway
            $transaction = $this->createPaidTransaction($eventTransaction, $event, $participants, $data);
            $this->finalizeTransaction($eventTransaction, $participants);

            $this->checkAllTotalTransaction($eventTransaction, $participants, $data);

            DB::commit();

            // Send invoice email (payment notification will be sent after successful payment)
            SendInvoiceTransactionEventEmail::dispatch($eventTransaction);

            return [
                'url' => $transaction->url
            ];
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to process transaction: ' . $e->getMessage());
        }
    }

    /**
     * Get the status of an event transaction
     */
    public function waitingPaymentWithSSE(string $slug, string $uuid)
    {
        // Check if client wants SSE (Server-Sent Events)
        if (request()->header('Accept') === 'text/event-stream') {
            return $this->createSSEResponse($slug, $uuid);
        }

        // Fallback to regular JSON response
        return $this->createJSONResponse($slug, $uuid);
    }

    protected function createSSEResponse(string $slug, string $uuid)
    {
        return response()->stream(function () use ($slug, $uuid) {
            // Send initial connection message
            $this->sendSSEMessage([
                'type' => 'connected',
                'message' => 'Connected to payment status stream'
            ]);

            $maxIterations = 750; // 25 minutes with 2-second intervals
            $iteration = 0;

            while ($iteration < $maxIterations) {
                try {
                    // Get current transaction status
                    $eventTransaction = $this->statusTransaction($slug, $uuid);

                    // Get latest transaction for status check
                    $latestTransaction = $eventTransaction->transactions()
                        ->orderBy('created_at', 'desc')
                        ->first();

                    $currentStatus = $latestTransaction->status ?? 'unpaid';

                    // Check payment status and send appropriate response
                    if ($currentStatus === 'paid') {
                        $this->sendSSEMessage([
                            'type' => 'payment_completed',
                            'status' => 'paid',
                            'transaction' => new \App\Http\Resources\User\Detail\OrderGroupWaitingPaymentResource($eventTransaction),
                            'redirect_url' => config('app.frontend_url') . '/events/' . $slug . '/' . $uuid . '/payment/success'
                        ]);
                        break; // Close connection on completion
                    } elseif ($currentStatus === 'expired') {
                        $this->sendSSEMessage([
                            'type' => 'payment_expired',
                            'status' => 'expired',
                            'transaction' => new \App\Http\Resources\User\Detail\OrderGroupWaitingPaymentResource($eventTransaction),
                            'message' => 'Payment expired. Please try again.'
                        ]);
                        break; // Close connection on failure
                    } else {
                        // Send pending status update
                        $this->sendSSEMessage([
                            'type' => 'payment_pending',
                            'message' => 'Waiting for payment...',
                            'status' => $currentStatus,
                            'transaction' => new \App\Http\Resources\User\Detail\OrderGroupWaitingPaymentResource($eventTransaction),
                        ]);
                    }

                    // Check if client disconnected
                    if (connection_aborted()) {
                        break;
                    }

                    sleep(2); // Check every 2 seconds
                    $iteration++;
                } catch (\Exception $e) {
                    break;
                }
            }

            // Send timeout message if max iterations reached
            if ($iteration >= $maxIterations) {
                $this->sendSSEMessage([
                    'type' => 'timeout',
                    'message' => 'Payment status check timeout. Please refresh the page.',
                    'duration' => '25 minutes'
                ]);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
        ]);
    }

    public function statusTransaction(string $slug, string $uuid)
    {
        $this->validateAndGetEvent($slug);

        $eventTransaction = $this->eventTransactionModel
            ->where('uuid', $uuid)
            ->whereHas('event', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->with(['event', 'transactions', 'participants'])
            ->first();
        $this->handleResourceNotExist($eventTransaction, 'Slug or Event Transaction Not Found.');

        return $eventTransaction;
    }

    protected function createJSONResponse(string $slug, string $uuid)
    {
        $eventTransaction = $this->statusTransaction($slug, $uuid);

        return $eventTransaction;
    }

    protected function sendSSEMessage(array $data): void
    {
        echo "data: " . json_encode($data) . "\n\n";
        ob_flush();
        flush();
    }

    protected function prepareMidtransRequestData($eventTransaction, $participants, $transactionNumber, $amount, $channelSetting, $feePG)
    {
        $paymentConfig = is_string($channelSetting->payment_config)
            ? json_decode($channelSetting->payment_config, true)
            : $channelSetting->payment_config;

        return [
            "transaction_details" => [
                "order_id" => $transactionNumber . '~' . $eventTransaction->code_booking,
                "gross_amount" => round($amount + $feePG),
                "payment_link_id" => $transactionNumber . '-' . $eventTransaction->code_booking,
            ],
            // "item_details" => $this->prepareItemDetails($participants),
            "customer_details" => $this->prepareCustomerDetails($participants, $eventTransaction->code_booking),
        ] + ($paymentConfig ?? []);
    }

    protected function prepareItemDetails($participants)
    {
        return $participants->groupBy('session_id')->map(function ($groupedParticipants) {
            $session = $groupedParticipants->first()->session;

            return [
                "merchant_name" => Str::limit($groupedParticipants->first()->event->company->name, 47),
                "brand" => Str::limit($groupedParticipants->first()->event->brand->name, 47),
                "category" => Str::limit($groupedParticipants->first()->event->name, 47),
                "name" => Str::limit($session->name, 47),
                "price" => $groupedParticipants->first()->total,
                "quantity" => $groupedParticipants->count(),
            ];
        })->values()->toArray();
    }

    protected function prepareCustomerDetails($participants, $codeBooking)
    {
        return [
            "first_name" => Str::limit($participants->first()->fullName, 47),
            "email" => Str::limit($participants->first()->email, 47),
            "phone" => Str::limit($participants->first()->phone, 17),
            "notes" => Str::limit("Payment Event ($codeBooking)", 247),
        ];
    }

    protected function createTransaction($eventTransaction, $transactionNumber, $amount, $billingNotes, $billingDueDate, $url, $response, $channel = null)
    {
        return Transaction::create([
            'uuid' => Uuid::uuid4()->toString(),
            'event_transaction_id' => $eventTransaction->id,
            'channel' => $channel,
            'type' => 'payment-gateway',
            'status' => 'unpaid',
            'transaction_number' => $transactionNumber . '~' . $eventTransaction->code_booking,
            'total_price' => $amount,
            'billing_date' => now()->format('Y-m-d H:i:s'),
            'billing_due_date' => $billingDueDate,
            'url' => $url,
            'response' => $response,
            'billing_notes' => $billingNotes,
        ]);
    }

    protected function checkAllTotalTransaction(EventTransaction $eventTransaction, Collection $participants, array $data): void
    {
        $price = $participants->sum('price');
        $voucher = $participants->sum('voucher');
        $tax = $participants->sum('tax_value');
        $fee = $participants->sum('fee');
        $pgFee = $participants->sum('pg_fee');
        $total = $participants->sum('total');

        if (round($price) != round($eventTransaction->total_price)) {
            throw new Exception('Total price amount mismatch in database. Expected: ' . round($eventTransaction->total_price) . ', Got: ' . round($price));
        }

        if ($data['total_price'] != round($eventTransaction->total)) {
            throw new Exception('Total transaction amount mismatchs. Expected: ' . round($eventTransaction->total) . ', Got: ' . $data['total_price']);
        }

        if (round($total) != round($eventTransaction->total)) {
            throw new Exception('Total transaction amount mismatch in database. Expected: ' . round($eventTransaction->total) . ', Got: ' . round($total));
        }

        if (round($voucher) != round($eventTransaction->total_voucher)) {
            throw new Exception('Total voucher amount mismatch in database. Expected: ' . round($eventTransaction->total_voucher) . ', Got: ' . round($voucher));
        }

        if (round($tax) != round($eventTransaction->total_tax)) {
            throw new Exception('Total tax amount mismatch in database. Expected: ' . round($eventTransaction->total_tax) . ', Got: ' . round($tax));
        }

        if (round($fee) != round($eventTransaction->total_fee)) {
            throw new Exception('Total fee amount mismatch in database. Expected: ' . round($eventTransaction->total_fee) . ', Got: ' . round($fee));
        }

        if (round($pgFee) != round($eventTransaction->total_pg)) {
            throw new Exception('Total PG fee amount mismatch in database. Expected: ' . round($eventTransaction->total_pg) . ', Got: ' . round($pgFee));
        }
    }

    protected function recalculateEventTransactionTotals(EventTransaction $eventTransaction): void
    {
        $participants = $this->model->where('event_transaction_id', $eventTransaction->id)->get();

        if ($participants->isEmpty()) {
            return;
        }

        $this->recalculateParticipantsPricing($participants, $eventTransaction->event);

        $this->updateEventTransactionTotals($eventTransaction, $participants);
    }

    protected function validateAndGetEvent(string $slug): Event
    {
        $event = $this->event->where('slug', $slug)->first();
        $this->handleResourceNotExist($event);

        if ($event->due_date && now()->toDateString() > $event->due_date) {
            throw new Exception('The event is no longer available. Due date has passed.');
        }

        if ($event->due_date == now()->toDateString() && $event->due_time && now()->toTimeString() > $event->due_time) {
            throw new Exception('The event is no longer available. Due time has passed.');
        }

        return $event;
    }

    protected function prepareUserContext(): array
    {
        $userId = null;

        if (auth('sanctum')->check()) {
            $userId = auth('sanctum')->id();
        } elseif (auth()->check()) {
            $userId = auth()->id();
        }

        $userContext = [
            'user_id' => $userId,
            'guest_token' => null
        ];

        if (!$userContext['user_id']) {
            // Try to get guest token from request header first (for API)
            $tokenValue = request()->header('X-Guest-Token') ?? request()->input('guest_token');

            $guestToken = null;

            if ($tokenValue) {
                $guestToken = GuestPersonalToken::findToken($tokenValue);

                if ($guestToken && $guestToken->isValid()) {
                    $guestToken->updateLastUsed();
                } else {
                    $guestToken = GuestPersonalToken::generateToken();
                }
            } else {
                $guestToken = GuestPersonalToken::generateToken();
            }

            $userContext['guest_token'] = $guestToken->getPlainTextToken();

            // Store in session for web compatibility (if session driver available)
            if (config('session.driver') !== 'array') {
                session()->put('guest_token', $userContext['guest_token']);
            }
        }

        return $userContext;
    }

    protected function validateSingleSession(array $sessionData, SessionPromotionView $sessionPromotion): void
    {
        // Validate price sesuai dengan database session
        if (isset($sessionData['unit_price'])) {
            $dbPrice = $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price;

            if ($sessionData['unit_price'] != $dbPrice) {
                throw new Exception('Unit price for session "' . $sessionPromotion->name . '" does not match database price. Expected: ' . $dbPrice . ', Got: ' . $sessionData['unit_price']);
            }
        }

        // Validate gross_total = unit_price * quantity
        if (isset($sessionData['gross_total']) && isset($sessionData['unit_price'])) {
            $expectedGrossTotal = $sessionData['unit_price'] * $sessionData['quantity'];

            if ($expectedGrossTotal != $sessionData['gross_total']) {
                throw new Exception('Gross total for session "' . $sessionPromotion->name . '" calculation error. Expected: ' . $expectedGrossTotal . ', Got: ' . $sessionData['gross_total']);
            }
        }

        // Check if session has ended
        $this->validateSessionTiming($sessionPromotion);

        // Check quota availability
        if ($sessionPromotion->quota < $sessionData['quantity']) {
            throw new Exception('Not enough quota available for session ' . $sessionPromotion->name);
        }
    }

    protected function validateSessionTiming(SessionPromotionView $sessionPromotion): void
    {
        $sessionDate = $sessionPromotion->date;
        $sessionEndTime = $sessionPromotion->due_time;
        $nowDate = now()->toDateString();
        $nowTime = now()->toTimeString();

        if ($sessionDate < $nowDate || ($sessionDate == $nowDate && $sessionEndTime && $nowTime > $sessionEndTime)) {
            throw new Exception('The session "' . $sessionPromotion->name . '" has already ended.');
        }
    }

    protected function validateParticipantLimit(int $totalQuantity): void
    {
        $limitTransaction = LimitTransaction::first();
        if ($limitTransaction && $totalQuantity > $limitTransaction->value) {
            throw new Exception('You can only create up to ' . $limitTransaction->value . ' participants.');
        }
    }

    protected function validateSessionsAvailability(array $sessions, Event $event): array
    {
        $sessionsData = [];
        $totalQuantity = collect($sessions)->sum('quantity');

        $this->validateParticipantLimit($totalQuantity);

        foreach ($sessions as $sessionData) {
            $sessionPromotion = $this->getSessionPromotion($sessionData['session_id']);

            $this->validateSingleSession($sessionData, $sessionPromotion);

            $sessionsData[] = [
                'session_data' => $sessionData,
                'session_promotion' => $sessionPromotion
            ];
        }

        return $sessionsData;
    }

    protected function getSessionPromotion(int $sessionId): SessionPromotionView
    {
        $sessionPromotion = $this->sessionPromotionView->where('session_id', $sessionId)->first();
        $this->handleResourceNotExist($sessionPromotion);
        return $sessionPromotion;
    }

    protected function smartCleanupTransactions(int $eventId, array $userContext, array $newSessionsData): ?EventTransaction
    {
        $existingEventTransaction = $this->eventTransactionModel->where([
            'event_id' => $eventId,
            'user_id' => $userContext['user_id'],
            'guest_token' => $userContext['guest_token'],
            'is_checkout' => false,
        ])->first();

        if (!$existingEventTransaction) {
            return null; // No existing transaction, will create new
        }

        // Get existing participants
        $existingParticipants = $this->model->where('event_transaction_id', $existingEventTransaction->id)->get();

        // Build map of new sessions requirement
        $newSessionsMap = [];
        foreach ($newSessionsData as $sessionItem) {
            $sessionId = $sessionItem['session_data']['session_id'];
            $quantity = $sessionItem['session_data']['quantity'];
            $newSessionsMap[$sessionId] = $quantity;
        }

        // Build map of existing participants by session
        $existingSessionsMap = [];
        foreach ($existingParticipants as $participant) {
            $sessionId = $participant->session_id;
            if (!isset($existingSessionsMap[$sessionId])) {
                $existingSessionsMap[$sessionId] = [];
            }
            $existingSessionsMap[$sessionId][] = $participant;
        }

        // Smart cleanup: Remove excess participants, keep what we can reuse
        foreach ($existingSessionsMap as $sessionId => $participants) {
            $newQuantity = $newSessionsMap[$sessionId] ?? 0;
            $existingQuantity = count($participants);

            if ($newQuantity < $existingQuantity) {
                // Remove excess participants (keep newest ones)
                $toDelete = array_slice($participants, 0, $existingQuantity - $newQuantity);
                foreach ($toDelete as $participant) {
                    $participant->delete();
                }
            }
        }

        // Remove participants for sessions that are no longer needed
        foreach ($existingSessionsMap as $sessionId => $participants) {
            if (!isset($newSessionsMap[$sessionId])) {
                foreach ($participants as $participant) {
                    $participant->delete();
                }
            }
        }

        return $existingEventTransaction;
    }

    protected function createEventTransaction(Event $event, array $userContext): EventTransaction
    {
        $eventTransactionData = [
            'event_id' => $event->id,
            'user_id' => $userContext['user_id'],
            'guest_token' => $userContext['guest_token'],
            'fee_id' => $event->company->feeEvent->id ?? null,
            'code_booking' => $this->generateRandomCodeBooking(),
            'event_voucher_id' => null,
            'total_before_promo' => 0,
            'total_after_promo' => 0,
            'total_price' => 0,
            'total_fee' => 0,
            'total_tax' => 0,
            'total_voucher' => 0,
            'is_mdr_customer' => $event->is_mdr_customer,
            'is_group' => true,
        ];

        return $this->eventTransactionModel->create($eventTransactionData);
    }

    protected function createParticipantsFromSessions(array $sessionsData, Event $event, EventTransaction $eventTransaction, array $userContext): Collection
    {
        $participants = collect();
        $existingParticipants = $this->model->where('event_transaction_id', $eventTransaction->id)->get();
        $existingBySession = $existingParticipants->groupBy('session_id');
        $totalParticipants = $this->calculateTotalParticipants($sessionsData);

        foreach ($sessionsData as $sessionItem) {
            $sessionData = $sessionItem['session_data'];
            $sessionPromotion = $sessionItem['session_promotion'];
            $sessionId = $sessionPromotion->session_id;

            $existingForSession = $existingBySession->get($sessionId, collect());
            $existingCount = $existingForSession->count();
            $neededCount = $sessionData['quantity'];

            // Reuse existing participants
            $reusedCount = min($existingCount, $neededCount);
            for ($i = 0; $i < $reusedCount; $i++) {
                $participant = $this->createOrUpdateParticipant(
                    [], // No base data needed for update
                    $event,
                    $sessionPromotion,
                    $totalParticipants,
                    $existingForSession[$i]
                );
                $participants->push($participant);
            }

            // Create new participants for remaining quantity
            $remainingCount = $neededCount - $reusedCount;
            for ($i = 0; $i < $remainingCount; $i++) {
                $participantData = $this->buildBaseParticipantData($event, $eventTransaction, $userContext, $sessionPromotion);

                $participant = $this->createOrUpdateParticipant(
                    $participantData,
                    $event,
                    $sessionPromotion,
                    $totalParticipants
                );
                $participants->push($participant);
            }
        }

        return $participants;
    }

    protected function buildBaseParticipantData(Event $event, EventTransaction $eventTransaction, array $userContext, SessionPromotionView $sessionPromotion): array
    {
        return [
            'event_id' => $event->id,
            'event_transaction_id' => $eventTransaction->id,
            'user_id' => $userContext['user_id'],
            'guest_token' => $userContext['guest_token'],
            'session_id' => $sessionPromotion->session_id,
            'class_id' => $sessionPromotion->class_id,
            'session_promotion_id' => $sessionPromotion->session_promotion_id,
            'country_code' => Country::where('name', 'LIKE', '%Indonesia%')->orWhere('code', 'ID')->first()->code ?? 'ID',
            'class_name' => $sessionPromotion->class_name,
            'session_name' => $sessionPromotion->name,
            'code' => $this->generateRandomCode(),
            'is_mdr_customer' => $event->is_mdr_customer,
            'is_group' => $eventTransaction->is_group,
        ];
    }

    protected function calculateTaxAndFee(Event $event, $basePrice, int $totalParticipants = 1): array
    {
        $taxValue = 0;
        $feeValue = 0;
        $feeId = null;

        // Calculate tax from event
        if ($event->tax && $event->tax > 0) {
            $totalBasePriceAllParticipants = $basePrice * $totalParticipants;
            $totalTax = $totalBasePriceAllParticipants * ($event->tax / 100);
            $taxValue = $totalTax / $totalParticipants;
        }

        // Calculate fee from event's company fee
        if ($event->company && $event->company->feeEvent) {
            $fee = $event->company->feeEvent;
            $feeId = $fee->id;

            // Check if fee is per ticket or per transaction
            if ($event->company->is_fee_by_ticket) {
                if ($fee->type_value === 'percent') {
                    $feeValue = $basePrice * ($fee->value / 100);
                } else {
                    $feeValue = $fee->value;
                }
            } else {
                if ($fee->type_value === 'percent') {
                    $totalBasePriceAllParticipants = $basePrice * $totalParticipants;
                    $totalTransactionFee = $totalBasePriceAllParticipants * ($fee->value / 100);
                    $feeValue = $totalTransactionFee / $totalParticipants;
                } else {
                    $feeValue = $fee->value / $totalParticipants;
                }
            }
        }

        return [
            'tax_value' => $taxValue,
            'fee_value' => $feeValue,
            'fee_id' => $feeId,
        ];
    }

    protected function updateEventTransactionTotals(EventTransaction $eventTransaction, Collection $participants): void
    {
        $totals = $this->calculateTransactionTotals($participants);

        $eventTransaction->update($totals);
    }

    protected function calculateTransactionTotals(Collection $participants): array
    {
        return [
            'total_before_promo' => $participants->sum('price_before_promo'),
            'total_after_promo' => $participants->sum('price_after_promo'),
            'total_price' => $participants->sum('price'),
            'total_voucher' => $participants->sum('voucher'),
            'total_fee' => $participants->sum('fee'),
            'total_tax' => $participants->sum('tax_value'),
            'total' => $participants->sum('total'),
            'is_mdr_customer' => $participants->first()->is_mdr_customer,
        ];
    }

    protected function calculateParticipantPricing(Event $event, SessionPromotionView $sessionPromotion, int $totalParticipants, $voucherAmount = 0, $voucherName = null, $voucherId = null): array
    {
        $unitPrice = $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price;

        // Handle voucher calculation with proper session eligibility check
        if ($voucherId) {
            $voucher = EventVoucher::find($voucherId);
            if ($voucher) {
                $voucherSession = EventVoucherSession::where('event_voucher_id', $voucher->id)
                    ->where('session_id', $sessionPromotion->session_id)
                    ->first();

                if ($voucherSession) {
                    $voucherName = $voucher->name;
                } else {
                    $voucherAmount = 0;
                    $voucherName = null;
                }
            }
        }

        // Calculate price after voucher
        $priceAfterVoucher = $unitPrice - $voucherAmount;

        // Calculate tax and fee based on price after voucher
        $taxAndFee = $this->calculateTaxAndFee($event, $priceAfterVoucher, $totalParticipants);

        // Calculate total: (price - voucher) + tax + service
        $totalPerParticipant = $priceAfterVoucher + $taxAndFee['tax_value'] + ($event->is_mdr_customer ? $taxAndFee['fee_value'] : 0);

        return [
            'class_name' => $sessionPromotion->class_name,
            'session_name' => $sessionPromotion->name,
            'voucher_name' => $voucherName,
            'price_before_promo' => $sessionPromotion->price,
            'price_after_promo' => $sessionPromotion->promotion_after_promo ?? null,
            'price' => round($unitPrice),
            'voucher' => $voucherAmount,
            'fee_id' => $taxAndFee['fee_id'],
            'fee' => $taxAndFee['fee_value'],
            'tax' => $event->tax,
            'tax_value' => $taxAndFee['tax_value'],
            'total' => round($totalPerParticipant, 2),
            'event_voucher_id' => $voucherId,
            'is_mdr_customer' => $event->is_mdr_customer,
        ];
    }

    protected function recalculateParticipantsPricing(Collection $participants, Event $event): void
    {
        $totalParticipants = $participants->count();

        // Group participants by voucher to handle proportional calculation
        $participantsWithVoucher = $participants->where('event_voucher_id', '!=', null);
        $participantsWithoutVoucher = $participants->where('event_voucher_id', null);

        // Handle participants without voucher
        foreach ($participantsWithoutVoucher as $participant) {
            try {
                $sessionPromotion = $this->getSessionPromotion($participant->session_id);

                $pricingData = $this->calculateParticipantPricing(
                    $event,
                    $sessionPromotion,
                    $totalParticipants,
                    0, // No voucher
                    null,
                    null
                );

                $participant->update($pricingData);
            } catch (Exception $e) {
                continue;
            }
        }

        // Handle participants with voucher - need proportional calculation like in redeemVoucher
        if ($participantsWithVoucher->isNotEmpty()) {
            $voucherGroups = $participantsWithVoucher->groupBy('event_voucher_id');

            foreach ($voucherGroups as $voucherId => $voucherParticipants) {
                try {
                    $voucher = EventVoucher::find($voucherId);
                    if (!$voucher) {
                        continue;
                    }

                    // Find eligible participants based on voucher sessions (like in redeemVoucher)
                    $eligibleParticipants = [];
                    $totalEligiblePrice = 0;

                    foreach ($voucherParticipants as $participant) {
                        $voucherSession = EventVoucherSession::where('event_voucher_id', $voucher->id)
                            ->where('session_id', $participant->session_id)
                            ->first();

                        if ($voucherSession) {
                            $eligibleParticipants[] = $participant;
                            $sessionPromotion = $this->getSessionPromotion($participant->session_id);
                            $unitPrice = $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price;
                            $totalEligiblePrice += $unitPrice;
                        }
                    }

                    if (empty($eligibleParticipants) || $totalEligiblePrice <= 0) {
                        continue;
                    }

                    // Calculate total promo amount (like in redeemVoucher)
                    [$totalPromo] = $this->calculatePromo($totalEligiblePrice, $voucher);

                    if ($totalPromo <= 0) {
                        continue;
                    }

                    // Apply promo to eligible participants proportionally (like in redeemVoucher)
                    foreach ($eligibleParticipants as $participant) {
                        $sessionPromotion = $this->getSessionPromotion($participant->session_id);
                        $basePrice = $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price;
                        $participantPromo = ($basePrice / $totalEligiblePrice) * $totalPromo;

                        // Round to avoid rounding point precision issues
                        $participantPromo = round($participantPromo, 2);

                        // Use calculateParticipantPricing with the calculated proportional voucher amount
                        $pricingData = $this->calculateParticipantPricing(
                            $event,
                            $sessionPromotion,
                            $totalParticipants,
                            $participantPromo, // Proportional voucher amount
                            $voucher->name,
                            $voucher->id
                        );

                        $participant->update($pricingData);
                    }
                } catch (Exception $e) {
                    continue;
                }
            }
        }
    }

    protected function createOrUpdateParticipant(array $participantData, Event $event, SessionPromotionView $sessionPromotion, int $totalParticipants, ?Participant $existingParticipant = null): Participant
    {
        // Get existing voucher data if updating participant
        $voucherId = $existingParticipant ? $existingParticipant->event_voucher_id : null;
        $voucherAmount = $existingParticipant ? ($existingParticipant->voucher ?? 0) : 0;
        $voucherName = $existingParticipant ? ($existingParticipant->voucher_name ?? null) : null;

        $pricingData = $this->calculateParticipantPricing(
            $event,
            $sessionPromotion,
            $totalParticipants,
            $voucherAmount,
            $voucherName,
            $voucherId
        );

        if ($existingParticipant) {
            $existingParticipant->update($pricingData);
            return $existingParticipant->fresh();
        }

        return $this->model->create(array_merge($participantData, $pricingData));
    }

    protected function calculateTotalParticipants(array $sessionsData): int
    {
        return collect($sessionsData)->sum(function ($sessionItem) {
            return $sessionItem['session_data']['quantity'];
        });
    }

    protected function validateEventTransactionOwnership(EventTransaction $eventTransaction, array $userContext): void
    {
        $isOwner = false;

        if ($userContext['user_id']) {
            $isOwner = $eventTransaction->user_id === $userContext['user_id'];
        } elseif ($userContext['guest_token']) {
            $isOwner = $eventTransaction->guest_token === $userContext['guest_token'];
        }

        if (!$isOwner) {
            throw new Exception('You do not have permission to update this transaction.');
        }

        if ($eventTransaction->is_checkout) {
            throw new Exception('Cannot update participants for a checked out transaction.');
        }
    }

    protected function updateSingleParticipant(array $participantData, Event $event, EventTransaction $eventTransaction, array $userContext): void
    {
        $participant = $this->findParticipantForUpdate($participantData['id'], $event, $eventTransaction, $userContext);

        if (!$participant) {
            throw new Exception("Participant not found for ID: {$participantData['id']}");
        }

        $participantData['phone'] = $this->formatPhoneNumber($participantData['phone'], $participantData['country_code']);

        // Update participant details
        $updateData = [
            'domicile' => $participantData['domicile'] ?? $participant->domicile,
            'fullName' => $participantData['fullName'] ?? $participant->fullName,
            'email' => $participantData['email'] ?? $participant->email,
            'country_code' => $participantData['country_code'] ?? $participant->country_code,
            'phone' => $participantData['phone'] ?? $participant->phone,
        ];

        // Update is_group if provided in participant data
        if (isset($participantData['is_group'])) {
            $updateData['is_group'] = $participantData['is_group'];
        }

        $participant->update($updateData);
    }

    protected function findParticipantForUpdate(int $participantId, Event $event, EventTransaction $eventTransaction, array $userContext): ?Participant
    {
        $query = $this->model->where([
            'id' => $participantId,
            'event_id' => $event->id,
            'event_transaction_id' => $eventTransaction->id,
            'is_checkout' => false,
        ]);

        if ($userContext['user_id']) {
            $query->where('user_id', $userContext['user_id']);
        } elseif ($userContext['guest_token']) {
            $query->where('guest_token', $userContext['guest_token']);
        }

        return $query->first();
    }

    protected function findEventTransactionForUser(Event $event, array $userContext): ?EventTransaction
    {
        $query = $this->eventTransactionModel->where('event_id', $event->id);

        if ($userContext['user_id']) {
            $query->where('user_id', $userContext['user_id']);
        } elseif ($userContext['guest_token']) {
            $query->where('guest_token', $userContext['guest_token']);
        } else {
            return null;
        }

        return $query->orderBy('created_at', 'desc')->first();
    }

    protected function updateParticipantsAsGroup(array $groupData, Event $event, EventTransaction $eventTransaction, array $userContext): void
    {
        $participants = $this->model
            ->where('event_transaction_id', $eventTransaction->id)
            ->where('event_id', $event->id)
            ->when($userContext['user_id'], function ($query) use ($userContext) {
                return $query->where('user_id', $userContext['user_id']);
            })
            ->when($userContext['guest_token'], function ($query) use ($userContext) {
                return $query->where('guest_token', $userContext['guest_token']);
            })
            ->get();

        if ($participants->isEmpty()) {
            throw new Exception('No participants found for this transaction.');
        }

        $groupData['phone'] = $this->formatPhoneNumber($groupData['phone'], $groupData['country_code']);

        $updateData = [
            'fullName' => $groupData['fullName'] ?? null,
            'email' => $groupData['email'] ?? null,
            'country_code' => $groupData['country_code'] ?? null,
            'phone' => $groupData['phone'] ?? null,
            'domicile' => $groupData['domicile'] ?? null,
            'is_group' => true,
        ];

        // Remove null values to avoid overwriting existing data
        $updateData = array_filter($updateData, function ($value) {
            return $value !== null;
        });

        foreach ($participants as $participant) {
            $participant->update($updateData);
        }
    }

    protected function updateParticipantsIndividually(array $participantsData, Event $event, EventTransaction $eventTransaction, array $userContext): void
    {
        foreach ($participantsData as $participantData) {
            if (!isset($participantData['id'])) {
                throw new Exception('Participant ID is required for individual updates.');
            }

            $this->updateSingleParticipant($participantData, $event, $eventTransaction, $userContext);
        }
    }

    protected function getParticipantsCount(int $eventTransactionId): int
    {
        return $this->model->where('event_transaction_id', $eventTransactionId)->count();
    }

    protected function validateVoucher(EventVoucher $voucher, int $participantsCount): void
    {
        // Check if voucher is still valid based on date
        $currentDate = now()->toDateString();
        if ($currentDate < $voucher->date) {
            throw new Exception('Voucher is not yet active. Valid from: ' . $voucher->date);
        }

        if ($currentDate > $voucher->due_date) {
            throw new Exception('Voucher has expired. Valid until: ' . $voucher->due_date);
        }

        // Check if voucher has remaining quota
        if ($voucher->quota <= 0) {
            throw new Exception('Voucher quota has been exhausted.');
        }

        // Check if voucher quota is sufficient for participants count
        if ($participantsCount > $voucher->quota) {
            throw new Exception('Voucher quota is insufficient for ' . $participantsCount . ' participants. Available quota: ' . $voucher->quota);
        }
    }

    protected function calculatePromo($totalPrice, EventVoucher $voucher): array
    {
        $totalPromo = 0;

        if ($voucher->type === 'percent') {
            $totalPromo = $totalPrice * ($voucher->value / 100);
        } elseif ($voucher->type === 'nominal') {
            $totalPromo = min($voucher->value, $totalPrice); // Don't exceed total price
        }

        // Round to avoid rounding point precision issues
        $totalPromo = round($totalPromo, 2);

        return [$totalPromo];
    }


    protected function checkEventTransactionValidity($eventTransaction, $event, $isRedeem)
    {
        $this->handleErrorCondition($eventTransaction->event_id !== $event->id, 'Event mismatch.');

        $this->handleErrorCondition($isRedeem && $eventTransaction->is_voucher, 'Voucher is already used.');
    }

    protected function getParticipantsForTransaction(EventTransaction $eventTransaction): Collection
    {
        return $this->model->where('event_transaction_id', $eventTransaction->id)
            ->with(['session', 'sessionPromotionView'])
            ->get();
    }

    protected function validateParticipantsData(Collection $participants): void
    {
        foreach ($participants as $participant) {
            $this->handleErrorCondition(
                empty($participant->fullName) || empty($participant->email) || empty($participant->phone),
                'Participant data is incomplete. Please ensure that fullname, email, and phone are filled in and not empty.'
            );
        }
    }

    protected function createFreeTransaction(EventTransaction $eventTransaction, Event $event, ?int $userId): Transaction
    {
        return Transaction::create([
            'user_id' => $userId,
            'uuid' => Uuid::uuid4()->toString(),
            'event_transaction_id' => $eventTransaction->id,
            'type' => 'manual',
            'status' => 'paid',
            'channel' => 'free',
            'transaction_number' => $this->generateTransactionNumber(),
            'total_price' => 0,
            'paid_at' => Carbon::now(),
            'billing_date' => now()->format('Y-m-d H:i:s'),
            'billing_due_date' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
            'url' => config('app.frontend_url') . '/events/' . $event->slug . '/' . $eventTransaction->uuid . '/payment/success',
            'billing_notes' => 'Pembayaran Event ' . $event->name . ' - ' . $eventTransaction->code_booking,
        ]);
    }

    protected function createPaidTransaction(EventTransaction $eventTransaction, Event $event, Collection $participants, array $data): Transaction
    {
        $amount = $eventTransaction->total;
        $transactionNumber = $this->generateTransactionNumber();

        return $this->processPaymentGateway($eventTransaction, $participants, $event, $transactionNumber, $amount, $data);
    }

    protected function finalizeTransaction(EventTransaction $eventTransaction, Collection $participants): void
    {
        // First, validate all quotas before making any changes
        $this->validateQuotasBeforeFinalization($participants, $eventTransaction);

        // Update checkout status
        $this->model->where('event_transaction_id', $eventTransaction->id)->update(['is_checkout' => true]);
        $eventTransaction->update(['is_checkout' => true]);

        // Process quota deduction for each participant (now safe after validation)
        foreach ($participants as $participant) {
            $sessionPromotion = $this->sessionPromotionView->where('session_id', $participant->session_id)->first();
            $this->validateSessionTiming($sessionPromotion);
            $this->processParticipantQuota($participant, $eventTransaction);
        }
    }

    /**
     * Validate all quotas before finalizing transaction to prevent negative values
     */
    protected function validateQuotasBeforeFinalization(Collection $participants, EventTransaction $eventTransaction): void
    {
        // Group participants by session to check quotas efficiently
        $sessionPromotionGroups = $participants->groupBy('session_promotion_id');

        // Check session promotion quotas
        foreach ($sessionPromotionGroups as $sessionPromotionId => $promotionParticipants) {
            if ($sessionPromotionId) {
                $sessionPromotion = DB::table('session_promotions')->where('id', $sessionPromotionId)->first();
                if (!$sessionPromotion) {
                    throw new Exception("Session promotion with ID {$sessionPromotionId} not found");
                }

                $requiredQuota = $promotionParticipants->count();
                if ($sessionPromotion->quota < $requiredQuota) {
                    throw new Exception("Insufficient session promotion quota. Required: {$requiredQuota}, Available: {$sessionPromotion->quota}");
                }
            }
        }

        // Check voucher quota if applicable
        if ($eventTransaction->event_voucher_id) {
            $this->validateVoucherQuotaBeforeFinalization($participants, $eventTransaction);
        }
    }

    /**
     * Validate voucher quota before finalization
     */
    protected function validateVoucherQuotaBeforeFinalization(Collection $participants, EventTransaction $eventTransaction): void
    {
        $eventVoucher = EventVoucher::find($eventTransaction->event_voucher_id);
        if (!$eventVoucher) {
            return;
        }

        // Get all voucher sessions in one query
        $voucherSessions = EventVoucherSession::where('event_voucher_id', $eventVoucher->id)
            ->whereIn('session_id', $participants->pluck('session_id'))
            ->pluck('session_id')
            ->toArray();

        // Count eligible participants
        $eligibleParticipantsCount = $participants->whereIn('session_id', $voucherSessions)->count();

        if ($eligibleParticipantsCount > 0 && $eventVoucher->quota < $eligibleParticipantsCount) {
            throw new Exception("Insufficient voucher quota. Required: {$eligibleParticipantsCount}, Available: {$eventVoucher->quota}");
        }
    }

    protected function processParticipantQuota(Participant $participant, EventTransaction $eventTransaction): void
    {
        // Lock and update session quota
        $participantSession = $participant->session()->lockForUpdate()->first();
        if ($participantSession) {
            $participantSession->updateQuota(-1, 'Buy Session');
        }

        // Update session promotion quota if exists
        $sessionPromotion = $participant->sessionPromotion()->lockForUpdate()->first();
        if ($sessionPromotion) {
            $sessionPromotion->decrement('quota');
        }

        // Handle voucher quota if applicable
        if ($eventTransaction->event_voucher_id) {
            $this->processVoucherQuota($participant, $eventTransaction);
        }
    }

    protected function processVoucherQuota(Participant $participant, EventTransaction $eventTransaction): void
    {
        $eventVoucher = $eventTransaction->eventVoucher()->lockForUpdate()->first();
        if (!$eventVoucher) {
            return;
        }

        $voucherSession = EventVoucherSession::where('event_voucher_id', $eventVoucher->id)
            ->where('session_id', $participant->session_id)
            ->first();

        if ($voucherSession) {
            $eventVoucher->decrement('quota');
        }
    }

    protected function sendNotificationEmails(EventTransaction $eventTransaction, Collection $participants): void
    {
        SendInvoiceTransactionEventEmail::dispatch($eventTransaction);

        foreach ($participants as $participant) {
            dispatch(new SendPaymentEmail($participant));
        }
    }

    protected function processPaymentGateway(EventTransaction $eventTransaction, Collection $participants, Event $event, string $transactionNumber, $amount, array $data): Transaction
    {
        // Get channel setting for payment fees
        $channelSetting = $this->getChannelSetting($data);

        // Calculate payment gateway fees
        $fees = $this->calculatePaymentGatewayFees($amount, $channelSetting, $participants->count());

        // Update participants with payment gateway fees
        $participants = $this->applyPaymentGatewayFeesToParticipants($participants, $fees['feePerTicket'], $fees['realFeePerTicket'], $channelSetting);

        // Update event transaction with fees and totals in one go
        $totals = $this->calculateTransactionTotals($participants);
        $eventTransaction->update(array_merge($totals, [
            'channel_setting_id' => $channelSetting->id,
            'total_pg' => $fees['feePG'],
            'total_real_pg' => $fees['realFeePG'],
        ]));

        // Prepare Midtrans request
        $requestData = $this->prepareMidtransRequestData($eventTransaction, $participants, $transactionNumber, $amount, $channelSetting, $fees['feePG']);

        // Send request to Midtrans
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode(config('midtrans.server_key') . ':'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ])->post(config('midtrans.endpoint'), $requestData);
        $this->handleMidtransResponse($response);

        // Create transaction record
        return $this->createTransaction(
            $eventTransaction,
            $transactionNumber,
            $amount + $fees['feePG'],
            "Payment Event ({$eventTransaction->code_booking})",
            now()->addMinutes(20)->format('Y-m-d H:i:s'),
            config('app.frontend_url') . '/events/' . $eventTransaction->event->slug . '/' . $eventTransaction->uuid . '/waiting',
            $response->json(),
            $channelSetting->name
        );
    }

    protected function getChannelSetting(array $data): ChannelSetting
    {
        if (!isset($data['channel_setting_id'])) {
            throw new Exception('Channel setting ID is required');
        }

        $channelSetting = ChannelSetting::where('uuid', $data['channel_setting_id'])
            ->where('is_active', true)
            ->first();
        $this->handleResourceNotExist($channelSetting, 'Channel Setting not found or inactive.');

        return $channelSetting;
    }

    protected function calculatePaymentGatewayFees($amount, ChannelSetting $channelSetting, int $participantCount): array
    {
        $feePG = 0;
        $realFeePG = 0;

        if ($channelSetting->value_type === 'nominal') {
            $feePG = $channelSetting->value;
            $realFeePG = $channelSetting->real_value;
        } elseif ($channelSetting->value_type === 'percent') {
            $feePG = $amount * ($channelSetting->value / 100);
            $realFeePG = $amount * ($channelSetting->real_value / 100);
        }

        $feePerTicket = $participantCount > 0 ? $feePG / $participantCount : 0;
        $realFeePerTicket = $participantCount > 0 ? $realFeePG / $participantCount : 0;

        return [
            'feePG' => $feePG,
            'realFeePG' => $realFeePG,
            'feePerTicket' => $feePerTicket,
            'realFeePerTicket' => $realFeePerTicket
        ];
    }

    protected function applyPaymentGatewayFeesToParticipants(Collection $participants, $feePerTicket, $realFeePerTicket, ChannelSetting $channelSetting)
    {
        $participants->each(function ($participant) use ($feePerTicket, $realFeePerTicket, $channelSetting) {
            $participant->fill([
                'channel_setting_id' => $channelSetting->id,
                'pg_fee' => $feePerTicket,
                'real_pg_fee' => $realFeePerTicket,
                'total' => $participant->total + $feePerTicket,
            ]);
        });

        // Simpan sekaligus → kurangi query
        $participants->each->save();

        return $participants;
    }

    protected function handleMidtransResponse($response): void
    {
        $errorMessages = $response->json('status_message') ?? ['Unknown error'];
        $this->handleErrorCondition(
            $response->json('status_code') >= 400,
            "Failed to create transaction with Midtrans: " . json_encode($errorMessages),
            422
        );
    }
}
