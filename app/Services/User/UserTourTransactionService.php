<?php

namespace App\Services\User;

use Exception;
use App\Models\Tour;
use Ramsey\Uuid\Uuid;
use App\Models\TicketTour;
use App\Models\TourVoucher;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Traits\HasBasicCrud;
use App\Models\TourParticipant;
use App\Models\TourTransaction;
use App\Models\TourVoucherTicket;
use App\Models\TourTicketOverview;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Http;
use App\Traits\HasRandomCodeAndPriceCalculator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Class UserTourTransactionService.
 */
class UserTourTransactionService
{
    use HasBasicCrud, HasHttpResponse, HasRandomCodeAndPriceCalculator;

    protected $model;

    protected $transaction;

    protected $tourTransaction;

    protected $participant;

    protected $tourTicketOverview;

    public function __construct(Tour $tour, Transaction $transaction, TourTransaction $tourTransaction, TourParticipant $participant, TourTicketOverview $tourTicketOverview)
    {
        $this->model = $tour;

        $this->transaction = $transaction;

        $this->tourTransaction = $tourTransaction;

        $this->participant = $participant;

        $this->tourTicketOverview = $tourTicketOverview;
    }

    public function storeTicket(array $data, string $slug)
    {
        $tour = $this->findBySlug($slug);
        $data['user_id'] = auth()->id();
        $this->checkTicketTour($tour, $data['ticket_tour_id']);

        try {
            DB::beginTransaction();

            $ticketTour = $this->getTicketTour($data['ticket_tour_id'], $data['date'], $tour->id);

            $tourTransaction = $this->tourTransaction->updateOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'tour_id' => $ticketTour->tour_id,
                    'is_checkout' => false
                ],
                [
                    'ticket_tour_promotion_id' => null,
                    'tour_voucher_id' => null,
                    'type' => null,
                    'promo' => null,
                    'is_voucher' => false,
                    'total_before_promo' => null,
                    'total_after_promo' => null,
                    'total_tax' => null,
                    'total_price' => null,
                    'ticket_tour_id' => $data['ticket_tour_id'],
                    'total_ticket' => $data['quantity'],
                    'date_booking' => $data['date'],
                    'code_booking' => $this->generateRandomCodeBooking(),
                ]
            );

            $existingTourTransaction = $this->tourTransaction->where([
                'tour_id' => $ticketTour->tour_id,
                'user_id' => $data['user_id'],
                'is_checkout' => false,
            ])->first();

            if ($existingTourTransaction) {
                $this->participant->where('tour_transaction_id', $existingTourTransaction->id)->delete();
            }

            $tourParticipants = collect();

            for ($i = 0; $i < $data['quantity']; $i++) {
                $participant = $this->participant->create([
                    'user_id' => $data['user_id'],
                    'tour_id' => $tour->id,
                    'ticket_tour_id' => $data['ticket_tour_id'],
                    'tour_transaction_id' => $tourTransaction->id,
                    'code' => $this->generateRandomCode(),
                    'tax' => $tour->tax,
                    'date_booking' => $data['date'],
                    'ticket' => $data['quantity'],
                    'is_checkout' => false
                ]);

                $tourParticipants->push($participant);
            }

            DB::commit();

            return $tourTransaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to buy tickets: ' . $e->getMessage());
        }
    }

    public function detailTourParticipant(array $data, string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);
        $tourTransaction = $this->getTourTransactionByUuid($uuid);

        $this->validateTourAndTransaction($tour, $tourTransaction);

        $data['user_id'] = auth()->id();

        return $this->handleParticipantUpdate($data, $tourTransaction, $tour);
    }

    public function checkQuota(string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);
        $tourTransaction = $this->getTourTransactionByUuid($uuid, ['tourParticipants']);
        $ticketTour = $this->getTicketTour($tourTransaction->ticket_tour_id, $tourTransaction->date_booking, $tour->id);

        // Inisialisasi total berdasarkan tipe transaksi
        if ($tourTransaction->type == 'group') {
            $participant = $tourTransaction->tourParticipants->first();
            $totalDomestic = ($participant->citizenship === 'ID_Indonesia') ? $tourTransaction->total_ticket : 0;
            $totalForeigner = ($participant->citizenship !== 'ID_Indonesia') ? $tourTransaction->total_ticket : 0;
        } else {
            // Jika tipe single, hitung berdasarkan citizenship dari masing-masing participant
            $totals = $tourTransaction->tourParticipants->reduce(function ($carry, $participant) {
                $carry['domestic'] += ($participant->citizenship === 'ID_Indonesia') ? 1 : 0;
                $carry['foreigner'] += ($participant->citizenship !== 'ID_Indonesia') ? 1 : 0;
                return $carry;
            }, ['domestic' => 0, 'foreigner' => 0]);

            $totalDomestic = $totals['domestic'];
            $totalForeigner = $totals['foreigner'];
        }

        $this->handleErrorCondition($totalDomestic > 0 && $ticketTour->ticket_quota_domestic < $totalDomestic, "Insufficient domestic quota for $totalDomestic participants.", 422);

        $this->handleErrorCondition($totalForeigner > 0 && $ticketTour->ticket_quota_foreigner < $totalForeigner, "Insufficient foreigner quota for $totalForeigner participants.", 422);

        return [$totalDomestic, $totalForeigner];
    }

    public function redeemVoucher(string $uuid, string $voucherCode, string $slug): TourTransaction
    {
        return DB::transaction(function () use ($uuid, $voucherCode, $slug) {
            $tour = $this->findBySlug($slug);
            $tourTransaction = $this->getTourTransactionByUuid($uuid);

            $this->checkTourTransactionValidity($tourTransaction, $tour, true);

            $voucher = TourVoucher::where('tour_id', $tour->id)
                ->whereRaw('BINARY code = ?', [$voucherCode])
                ->first();
            $this->handleResourceNotExist($voucher, "Code Voucher or Tour Not Match");

            $participantsCount = $tourTransaction->total_ticket;
            $this->validateVoucher($voucher, $participantsCount);

            $participants = $this->participant->where('tour_transaction_id', $tourTransaction->id)->get();

            $this->applyVoucherToParticipants($participants, $voucher, $tourTransaction);

            return $tourTransaction;
        });
    }

    public function deleteVoucherCode(string $uuid, string $slug): TourTransaction
    {
        return DB::transaction(function () use ($uuid, $slug) {
            $tour = $this->findBySlug($slug);
            $tourTransaction = $this->getTourTransactionByUuid($uuid);

            $this->checkTourTransactionValidity($tourTransaction, $tour, false);

            $participants = $this->participant->where('tour_transaction_id', $tourTransaction->id)->get();

            foreach ($participants as $participant) {
                $participant->update([
                    'price' => $participant->price + $participant->voucher,
                    'voucher' => null,
                    'price_voucher' => null,
                    'tour_voucher_id' => null,
                    'is_voucher' => false,
                ]);
            }

            $tourTransaction->update([
                'total_price' => $tourTransaction->total_price + $tourTransaction->promo,
                'tour_voucher_id' => null,
                'promo' => null,
                'is_voucher' => false,
            ]);

            return $tourTransaction;
        });
    }

    public function detailTourTransaction(string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);

        $tourTransaction = $this->tourTransaction->with('tourParticipants', 'ticketTour', 'transaction', 'tourVoucher')
            ->where('tour_id', $tour->id)
            ->where('uuid', $uuid)
            ->first();

        if (!$tourTransaction) {
            return [
                'tour' => $tour,
                'tour_transaction' => null, // Set ke null jika tidak ada
                'message' => 'Tour transaction not found.'
            ];
        }

        return [
            'tour' => $tour,
            'tour_transaction' => $tourTransaction
        ];
    }

    public function detailTourTransactionSuccess(string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);

        $tourTransaction = $this->tourTransaction->with('tourParticipants', 'ticketTour', 'transaction', 'tourVoucher')
            ->where('tour_id', $tour->id)
            ->where('uuid', $uuid)
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid');
            })
            ->first();

        if (!$tourTransaction) {
            return [
                'tour' => $tour,
                'tour_transaction' => null, // Set ke null jika tidak ada
                'message' => 'Tour transaction not found.'
            ];
        }

        return [
            'tour' => $tour,
            'tour_transaction' => $tourTransaction
        ];
    }

    public function getTourParticipant(string $slug, string $uuid)
    {
        $this->findBySlug($slug);
        $tourTransaction = $this->getTourTransactionByUuid($uuid, ['tourParticipants', 'tourParticipants.ticketTour', 'ticketTour', 'transaction', 'tour', 'tour.brand']);

        return $tourTransaction;
    }

    public function tourTransaction(string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);
        $tourTransaction = $this->getTourTransactionByUuid($uuid);
        $user_id = auth()->id();

        $this->checkTourTransactionValidity($tourTransaction, $tour, false);

        try {
            DB::beginTransaction();

            $participants = $this->getAndValidateParticipants($tour->id, $user_id, $tourTransaction);

            $totalPrice = $this->calculateTotalPriceAndUpdateQuotas($participants, $slug, $uuid);

            $transactionNumber = $this->generateTransactionNumber();

            $trans = ($totalPrice == 0)
                ? $this->createFreeTransaction($transactionNumber, $tourTransaction, $user_id, $tour)
                : $this->createPaidTransaction($transactionNumber, $tourTransaction, $participants, $totalPrice);

            $this->markParticipantsAndTransactionAsCheckout($tourTransaction);

            DB::commit();

            return $trans->url;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getDetailPaymentInvoice(string $slug, string $uuid)
    {
        $tour = $this->findBySlug($slug);

        $tourTransaction = $this->tourTransaction->with('tourParticipants', 'ticketTour', 'transaction', 'tourVoucher', 'tour', 'tour.company', 'tour.brand')
            ->where('tour_id', $tour->id)
            ->where('uuid', $uuid)
            ->where('is_checkout', true)
            ->whereHas('transaction')
            ->first();

        $this->handleResourceNotExist($tourTransaction, 'slug and transaction not matching');

        return $tourTransaction;
    }

    private function getAndValidateParticipants($tourId, $userId, $tourTransaction)
    {
        $this->deleteOtherParticipants($tourTransaction->tour, $tourTransaction, $tourTransaction->type === 'single' ? null : $this->getParticipantsQuery($tourId, $userId)->first());

        $participants = $this->getParticipantsQuery($tourId, $userId)->get();

        $this->handleErrorCondition($participants->isEmpty(), "No participants found for this tour and user.", 404);

        return $participants;
    }

    private function calculateTotalPriceAndUpdateQuotas($participants, $slug, $uuid)
    {
        $totalPrice = 0;
        $quota = $this->checkQuota($slug, $uuid);

        // Initialize variables to accumulate totals
        $totalBeforePromo = 0;
        $totalAfterPromo = 0;
        $totalTax = 0;
        $totalPrice = 0;

        foreach ($participants as $participant) {
            $view = $this->getTicketOverview($participant->ticket_tour_id, $participant->date_booking);
            $participantTicket = $participant->ticketTour->ticketTourHasQuotas()->where('date', $participant->date_booking)->lockForUpdate()->first();
            $ticketPromotion = $participant->ticketTourPromotion()->lockForUpdate()->first();

            [$participant, $price, $priceBeforePromo, $price_with_tax, $tax_value, $tourTransaction] = $this->updateParticipantPrice($participant, $view, $participant->tour, $totalBeforePromo, $totalAfterPromo, $totalTax, $totalPrice);
            $this->updateParticipantQuota($participant, $quota, $participantTicket, $ticketPromotion);

            // Accumulate totals for the transaction
            $totalBeforePromo += $priceBeforePromo;
            $totalAfterPromo += ($price === $priceBeforePromo) ? 0 : $price;
            $totalTax += $tax_value;
            $totalPrice += $price_with_tax;
        }

        $updateData = $this->prepareUpdateData(
            [],
            $participant->type,
            $view,
            $price,
            $priceBeforePromo,
            $price_with_tax,
            $tax_value,
            $participant->tour->tax,
            $participant->tourTransaction->type === 'single' ? 1 : $participant->ticket,
            $participant->type === 'single' ? $totalBeforePromo : null,
            $participant->type === 'single' ? $totalAfterPromo : null,
            $participant->type === 'single' ? $totalTax : null,
            $participant->type === 'single' ? $totalPrice : null
        );

        $tourTransaction = $participant->tourTransaction->update($updateData);

        if ($ticketPromotion) {
            $totalTicket = $participants->first()->tourTransaction->total_ticket;

            $this->handleErrorCondition($ticketPromotion->quota < $totalTicket, "Insufficient promotion quota for $totalTicket participants.", 422);

            $ticketPromotion->decrement('quota', $totalTicket);
        }

        if ($participant->tour_voucher_id) {
            $tourTransaction = $this->applyVoucherToParticipants($participants, $participant->tourTransaction->tourVoucher, $participant->tourTransaction);

            $this->updateVoucherQuota($participants->first()->tourTransaction);

            return $tourTransaction->total_price;
        }

        return $totalPrice;
    }

    private function createFreeTransaction($transactionNumber, $tourTransaction, $user_id, $tour)
    {
        return Transaction::create([
            'user_id' => $user_id,
            'uuid' => Uuid::uuid4()->toString(),
            'tour_transaction_id' => $tourTransaction->id,
            'source_type' => 'tour',
            'type' => 'manual',
            'status' => 'paid',
            'channel' => 'free',
            'transaction_number' => $transactionNumber,
            'total_price' => 0,
            'billing_date' => now()->format('Y-m-d H:i:s'),
            'billing_due_date' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
            'url' => config('app.frontend_url') . '/' . 'tours/' . $tour->slug . '/' . $tourTransaction->uuid . '/payment/success',
            'billing_notes' => 'Pembayaran Tour ' . $tour->name . ' - ' . $tourTransaction->code_booking,
        ]);
    }

    private function createPaidTransaction($transactionNumber, $tourTransaction, $participants, $totalPrice)
    {
        $participant = $participants->first();
        $itemDetails = $participants->map(function ($participant) {
            $price = $participant->type === 'single'
                ? floor($participant->price)
                : floor($participant->price / $participant->ticket); // Membulatkan per item jika group

            return [
                "merchant_name" => Str::limit($participant->tour->company->name, 47),
                "brand" => Str::limit($participant->tour->brand->name, 47),
                "category" => Str::limit($participant->tour->name, 47),
                "name" => Str::limit($participant->ticketTour->name, 47),
                "price" => $price,
                "quantity" => $participant->ticket,
            ];
        })->toArray();

        // Hitung ulang total price dari item_details untuk memastikan balance
        $computedTotalPrice = array_reduce($itemDetails, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $requestData = [
            "transaction_details" => [
                "order_id" => $transactionNumber . '~' . $tourTransaction->code_booking,
                "gross_amount" => $computedTotalPrice, // Gunakan hasil perhitungan baru
                "payment_link_id" => $transactionNumber . '-' . $tourTransaction->code_booking,
            ],
            "credit_card" => [
                "secure" => true
            ],
            "expiry" => [
                "duration" => 20,
                "unit" => "minutes"
            ],
            "customer_details" => [
                "first_name" => Str::limit($participant->full_name, 47),
                "email" => Str::limit($participant->email, 47),
                "phone" => Str::limit($participant->phone, 47),
                "notes" => Str::limit("Payment Tour ($tourTransaction->code_booking)", 247),
            ],
            "item_details" => $itemDetails
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($tourTransaction->tour->company->server_key . ':'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ])->post(config('midtrans.endpoint_tour'), $requestData);

        $errorMessages = $response->json('error_messages') ?? ['Unknown error'];
        $errorMessageString = is_array($errorMessages) ? json_encode($errorMessages) : $errorMessages;

        $this->handleErrorCondition($response->failed(), "Failed to create transaction with Midtrans: " . $errorMessageString, 422);

        $response = $response->json();

        return Transaction::create([
            'user_id' => auth()->id(),
            'uuid' => Uuid::uuid4()->toString(),
            'tour_transaction_id' => $tourTransaction->id,
            'source_type' => 'tour',
            'type' => 'payment-gateway',
            'status' => 'unpaid',
            'transaction_number' => $transactionNumber . '~' . $tourTransaction->code_booking,
            'total_price' => $computedTotalPrice, // Simpan computed total price
            'billing_date' => now()->format('Y-m-d H:i:s'),
            'billing_due_date' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
            'url' => $response['payment_url'],
            'billing_notes' => 'Payment Tour (' . $tourTransaction->code_booking . ')',
        ]);
    }

    private function markParticipantsAndTransactionAsCheckout($tourTransaction)
    {
        $this->participant->where('tour_transaction_id', $tourTransaction->id)->update(['is_checkout' => true]);
        $tourTransaction->update(['is_checkout' => true]);
    }

    private function updateVoucherQuota($tourTransaction)
    {
        if ($tourTransaction->tour_voucher_id) {
            $tourVoucher = $tourTransaction->tourVoucher()->lockForUpdate()->first();

            $this->handleErrorCondition($tourTransaction->total_ticket < 0, "Insufficient voucher quota for your transaction.", 422);

            $tourVoucher->decrement('quota', 1);
        }
    }

    private function updateParticipantPrice($participant, $view, $tour)
    {
        [$price, $priceBeforePromo] = $this->calculatePrices($participant->citizenship, $view, $participant->type === 'single' ? 1 : $participant->ticket);
        [$price_with_tax, $tax_value] = $this->calculatePriceWithTax($price, $tour->tax);

        $updateData = $this->prepareUpdateData(
            [],
            $participant->type,
            $view,
            $price,
            $priceBeforePromo,
            $price_with_tax,
            $tax_value,
            $tour->tax,
            $participant->tourTransaction->type === 'single' ? 1 : $participant->ticket,
        );

        $participant->update($updateData);

        return [$participant, $price, $priceBeforePromo, $price_with_tax, $tax_value, $participant->tourTransaction];
    }

    private function updateParticipantQuota($participant, $quota, $participantTicket)
    {
        $quotaColumn = $participant->citizenship === 'ID_Indonesia' ? 'quota_domestic' : 'quota_foreigner';
        $quotaAmount = $participant->citizenship === 'ID_Indonesia' ? $quota[0] : $quota[1];

        $this->handleErrorCondition($participantTicket->$quotaColumn < $quotaAmount, "Insufficient ticket quota for $quotaAmount participants.", 422);

        $participantTicket->decrement($quotaColumn, $participant->type === 'single' ? 1 : $quotaAmount);
    }

    private function getParticipantsQuery($tourId, $userId)
    {
        return $this->participant->with(['ticketTour', 'tourTransaction'])
            ->where('tour_id', $tourId)
            ->where('is_checkout', false)
            ->where('user_id', $userId);
    }

    private function getEligibleParticipantsAndTotal($participants, $voucher, $type): array
    {
        $eligibleParticipants = [];
        $totalEligiblePrice = 0;

        if ($type == 'group') {
            $participant = $participants->first();
            if ($participant) {
                $voucherTicket = $this->getVoucherTicket($voucher, $participant->ticket_tour_id);
                if ($voucherTicket) {
                    $eligibleParticipants[] = $participant;
                    $totalEligiblePrice += $participant->price;
                }
            }
        } else {
            foreach ($participants as $participant) {
                $voucherTicket = $this->getVoucherTicket($voucher, $participant->ticket_tour_id);
                if ($voucherTicket) {
                    $eligibleParticipants[] = $participant;
                    $totalEligiblePrice += $participant->price;
                }
            }
        }


        return [$eligibleParticipants, $totalEligiblePrice];
    }

    private function getVoucherTicket($voucher, $ticketTourId)
    {
        $result = TourVoucherTicket::where('tour_voucher_id', $voucher->id)
            ->where('ticket_tour_id', $ticketTourId)
            ->first();

        $this->handleResourceNotExist($result);

        return $result;
    }

    private function checkTourTransactionValidity($tourTransaction, $tour, $isRedeem)
    {
        $this->handleErrorCondition($tourTransaction->tour_id !== $tour->id, "Tour mismatch.", 422);

        $this->handleErrorCondition($isRedeem && $tourTransaction->is_voucher, "Voucher is already used.", 422);
    }

    private function getParticipantsCount($tourTransactionId)
    {
        return $this->participant->where('tour_transaction_id', $tourTransactionId)->count();
    }

    private function validateVoucher($voucher, $participantsCount)
    {
        $currentDate = now();

        // Check if voucher quota is sold out
        $this->handleErrorCondition($voucher->quota <= 0, "Voucher quota has been sold out.", 422);

        // Check if voucher quota is sufficient for the number of participants
        $this->handleErrorCondition($voucher->quota < $participantsCount, "Insufficient voucher quota for $participantsCount participants.", 422);

        // Check if the voucher is within valid date range
        $this->handleErrorCondition($currentDate->lessThan($voucher->date) || $currentDate->greaterThan($voucher->due_date), "Voucher is not valid.", 422);
    }

    private function calculatePromo($priceBeforePromo, $voucher)
    {
        $promo = 0;
        if ($voucher->type === 'percent') {
            $promo = ($priceBeforePromo * $voucher->value) / 100;
        } elseif ($voucher->type === 'nominal') {
            $promo = $voucher->value;
        }

        $priceAfterPromo = $priceBeforePromo - $promo;

        return [$promo, $priceAfterPromo];
    }

    private function validateTourAndTransaction($tour, $tourTransaction)
    {
        $this->handleErrorCondition(!$tour || !$tourTransaction, "Tour or Transaction not found.", 404);
    }

    private function applyVoucherToParticipants($participants, $voucher, $tourTransaction)
    {
        [$eligibleParticipants, $totalEligiblePrice] = $this->getEligibleParticipantsAndTotal($participants, $voucher, $tourTransaction->type);

        if ($totalEligiblePrice > 0) {
            $tourParticipants = $this->updateParticipantsWithPromo($eligibleParticipants, $voucher);
            $totalPromo = collect($tourParticipants)->sum('voucher');

            $tourTransaction->update([
                'tour_voucher_id' => $voucher->id,
                'total_price' => $tourTransaction->total_price - $totalPromo,
                'promo' => $totalPromo,
                'is_voucher' => true,
            ]);
        }

        return $tourTransaction;
    }

    private function updateParticipantsWithPromo($eligibleParticipants, $voucher)
    {
        foreach ($eligibleParticipants as $participant) {
            [$totalPromo] = $this->calculatePromo($participant->price, $voucher);

            $participant->update([
                'voucher' => $totalPromo,
                'price' => $participant->price - $totalPromo,
                'price_voucher' => $participant->price - $totalPromo,
                'tour_voucher_id' => $voucher->id,
                'is_voucher' => true,
            ]);
        }

        return $eligibleParticipants;
    }

    private function handleParticipantUpdate(array $data, TourTransaction $tourTransaction, Tour $tour)
    {
        try {
            DB::beginTransaction();

            $data['type'] === 'single'
                ? $this->updateSingleParticipants($data['participants'], $tourTransaction, $tour)
                : $this->updateGroupParticipants($data, $tourTransaction, $tour);

            DB::commit();

            return $tourTransaction;
        } catch (Exception $e) {
            DB::rollBack();

            // Periksa jenis pengecualian untuk respons yang berbeda
            $statusCode = $e instanceof ModelNotFoundException ? 404 : 500;
            $message = $e instanceof ModelNotFoundException
                ? 'Resource not found: ' . $e->getMessage()
                : 'Failed to update participant: ' . $e->getMessage();

            return response()->json([
                'status' => 'error',
                'message' => $message,
            ], $statusCode);
        }
    }


    private function updateSingleParticipants(array $participants, TourTransaction $tourTransaction, Tour $tour)
    {
        // Initialize variables to accumulate totals
        $totalBeforePromo = 0;
        $totalAfterPromo = 0;
        $totalTax = 0;
        $totalPrice = 0;

        foreach ($participants as $participantData) {
            $participant = $this->getParticipant($participantData, $tourTransaction, $tour);
            $ticketTour = $this->getTicketTour($participant->ticket_tour_id, $participant->date_booking, $tour->id);

            // Calculate prices for each participant
            [$price, $priceBeforePromo] = $this->calculatePrices($participantData['citizenship'], $ticketTour, 1);
            [$priceWithTax, $taxValue] = $this->calculatePriceWithTax($price, $tour->tax);

            // Accumulate totals for the transaction
            $totalBeforePromo += $priceBeforePromo;
            $totalAfterPromo += ($price === $priceBeforePromo) ? 0 : $price;
            $totalTax += $taxValue;
            $totalPrice += $priceWithTax;

            // Prepare data for updating the participant
            $updateData = $this->prepareUpdateData($participantData, 'single', $ticketTour, $price, $priceBeforePromo, $priceWithTax, $taxValue, $tour->tax, $tourTransaction->total_ticket, $totalBeforePromo, $totalAfterPromo, $totalTax, $totalPrice);

            // Update the participant with the calculated data
            $participant->update($updateData);
            $tourTransaction->update($updateData);
        }

        // Apply voucher if applicable
        if ($tourTransaction->tour_voucher_id) {
            $this->applyVoucherToParticipants($tourTransaction->tourParticipants, $tourTransaction->tourVoucher, $tourTransaction);
        }
    }

    private function updateGroupParticipants(array $data, TourTransaction $tourTransaction, Tour $tour)
    {
        $participant = $this->getParticipant($data, $tourTransaction, $tour);

        $ticketTour = $this->getTicketTour($participant->ticket_tour_id, $participant->date_booking, $tour->id);

        [$price, $priceBeforePromo] = $this->calculatePrices($data['citizenship'], $ticketTour, $tourTransaction->total_ticket);
        [$price_with_tax, $tax_value] = $this->calculatePriceWithTax($price, $tour->tax);

        $updateData = $this->prepareUpdateData($data, 'group', $ticketTour, $price, $priceBeforePromo, $price_with_tax, $tax_value, $tour->tax, $tourTransaction->total_ticket);

        $participant->update($updateData);
        $tourTransaction->update($updateData);

        if ($tourTransaction->tour_voucher_id) {
            $this->applyVoucherToParticipants($tourTransaction->tourParticipants, $tourTransaction->tourVoucher, $tourTransaction);
        }
    }

    private function checkTicketTour(Tour $tour, $ticketTourId)
    {
        $ticketTour = TicketTour::where([
            'id' => $ticketTourId,
            'tour_id' => $tour->id,
        ])->first();

        $this->handleResourceNotExist($ticketTour, "Mismatch between Tour and Ticket. Please check the tour and ticket details.");
    }

    private function getParticipant(array $data, TourTransaction $tourTransaction, Tour $tour)
    {
        $participant = $this->participant->where([
            'id' => $data['id'],
            'tour_id' => $tour->id,
            'tour_transaction_id' => $tourTransaction->id,
            'is_checkout' => false,
        ])->first();

        $this->handleResourceNotExist($participant, "Participant not found.");

        return $participant;
    }

    private function deleteOtherParticipants(Tour $tour, TourTransaction $tourTransaction, $participant)
    {
        if ($participant !== null) {
            $this->participant->where([
                'tour_id' => $tour->id,
                'ticket_tour_id' => $participant->ticket_tour_id,
                'tour_transaction_id' => $tourTransaction->id,
                'is_checkout' => false,
            ])->where('id', '!=', $participant->id)->delete();
        }
    }

    private function getTicketTour($ticketTourId, $date, $tourId)
    {
        $ticketTour = $this->tourTicketOverview->where([
            'ticket_tour_id' => $ticketTourId,
            'date' => $date,
            'tour_id' => $tourId,
        ])->first();

        $this->handleResourceNotExist($ticketTour, "No tour ticket overview found for Ticket ID: $ticketTourId, Date: $date, Tour ID: $tourId.");

        return $ticketTour;
    }

    private function prepareUpdateData($data, $type, $ticketTour, $price, $priceBeforePromo, $price_with_tax, $tax_value, $tax, $ticketCount, $totalBeforePromo = null, $totalAfterPromo = null, $totalTax = null, $totalPrice = null)
    {

        return array_merge($data, [
            'ticket_tour_promotion_id' => $ticketTour->ticket_tour_promotion_id ?? null,
            'price_before_promo' => $priceBeforePromo,
            'price_after_promo' => $price === $priceBeforePromo ? null : $price,
            'type' => $type,
            'price' => $price_with_tax,
            'tax_value' => $tax_value,
            'tax' => $tax,
            'total_before_promo' => $type === 'single' ? $totalBeforePromo : $priceBeforePromo, // Untuk single kali total peserta
            'total_after_promo' => ($type === 'single' ? $totalPrice : $price) === ($type === 'single' ? $totalBeforePromo : $priceBeforePromo) ? null : ($type === 'single' ? $totalAfterPromo : $price), // Sama seperti di atas
            'total_tax' => $type === 'single' ? $totalTax : $tax_value, // Tax per grup
            'total_price' => $type === 'single' ? $totalPrice : $price_with_tax, // Total price untuk grup
            'ticket' => $type === 'single' ? 1 : $ticketCount, // Untuk grup, gunakan jumlah peserta
        ]);
    }

    private function calculatePrices($citizenship, $ticketTour, $ticketCount)
    {
        $isDomestic = $citizenship === 'ID_Indonesia';
        $price = $isDomestic ? ($ticketTour->price_after_promo_domestic ?? $ticketTour->ticket_price_domestic)
            : ($ticketTour->price_after_promo_foreigner ?? $ticketTour->ticket_price_foreigner);
        $priceBeforePromo = $isDomestic ? ($ticketTour->price_before_promo_domestic ?? $ticketTour->ticket_price_domestic)
            : ($ticketTour->price_before_promo_foreigner ?? $ticketTour->ticket_price_foreigner);

        return [$price * $ticketCount, $priceBeforePromo * $ticketCount];
    }

    private function getTourTransactionByUuid(string $uuid, array $relations = [])
    {
        $tourTransaction = $this->tourTransaction->where('uuid', $uuid)->where('is_checkout', false)->with($relations)->first();
        $this->handleResourceNotExist($tourTransaction);
        return $tourTransaction;
    }

    private function getTicketOverview($ticketTourId, $date)
    {
        return $this->tourTicketOverview->where('ticket_tour_id', $ticketTourId)
            ->where('date', $date)->lockForUpdate()->first();
    }
}
