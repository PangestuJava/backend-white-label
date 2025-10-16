<?php

namespace App\Services\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Event;
use Ramsey\Uuid\Uuid;
use App\Models\Session;
use App\Models\Participant;
use App\Models\Transaction;
use App\Traits\HasBasicCrud;
use App\Jobs\SendPaymentEmail;
use App\Traits\HasBasicSearch;
use App\Models\EventTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\SessionPromotionView;
use App\Traits\Http\HasHttpResponse;

/**
 * Class BuyTicketService.
 */
class BuyTicketService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    protected $modelEvent;

    protected $eventTransactionModel;

    public function __construct(Participant $participant, Event $event, EventTransaction $eventTransaction)
    {
        $this->model = $participant;

        $this->modelEvent = $event;

        $this->eventTransactionModel = $eventTransaction;
    }

    public function searchParticipant(?string $query, string $uuid, array $relations = [], int $perPage = 10)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $queryBuilder = $this->model->where('event_id', $event->id)
            ->where('is_checkout', true)
            ->where('is_free', true)
            ->whereHas('eventTransaction', function ($query) {
                $query->where('is_checkout', true);
                $query->where('is_free', true);
                $query->whereHas('transactions', function ($query) {
                    $query->where('status', 'paid');
                });
            })
            ->with($relations)
            ->latest();

        if ($query) {
            $queryBuilder->where(function ($q) use ($query) {
                $q->where('fullName', 'like', '%' . $query . '%')
                    ->orWhere('email', 'like', '%' . $query . '%')
                    ->orWhere('phone', 'like', '%' . $query . '%');
            });
        }

        return $queryBuilder->paginate($perPage);
    }

    public function createTicket(array $data, array $eventTransactionData, string $uuid)
    {
        $event = $this->modelEvent::where('uuid', $uuid)->first();
        $user_id = auth()->id();

        $data['user_id'] = $user_id ?? null;
        $data['event_id'] = $event->id;
        $data['code'] = $this->generateRandomCode();
        $data['is_checkout'] = false;

        $this->handleGuestToken($data);

        try {
            DB::beginTransaction();

            $existingEventTransaction = $this->eventTransactionModel->where([
                'event_id' => $event->id,
                'user_id' => $data['user_id'],
                'guest_token' => $data['guest_token'],
                'is_checkout' => false,
            ])->first();

            if ($existingEventTransaction) {
                $this->model->where('event_transaction_id', $existingEventTransaction->id)->delete();
            }

            $eventTransaction = $this->eventTransactionModel->updateOrCreate([
                'event_id' => $event->id,
                'user_id' => $data['user_id'],
                'guest_token' => $data['guest_token'],
                'is_checkout' => false,
            ], [
                'code_booking' => $this->generateRandomCodeBooking(),
            ]);

            $participants = collect();

            foreach ($data['sessions'] as $sessionData) {
                $sessionPromotion = SessionPromotionView::where('session_id', $sessionData['session_id'])->first();
                $this->handleResourceNotExist($sessionPromotion);

                if ($sessionPromotion->quota < $sessionData['quantity']) {
                    throw new Exception('Not enough quota available for session ' . $sessionPromotion->name);
                }

                [$price_with_tax, $tax_value] = $this->calculatePriceWithTax(
                    $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price,
                    $event->tax
                );

                for ($i = 0; $i < $sessionData['quantity']; $i++) {
                    $participant = $this->model->updateOrCreate([
                        'id' => $data['id'] ?? null,
                        'user_id' => $data['user_id'],
                        'guest_token' => $data['guest_token'],
                        'event_id' => $event->id,
                        'is_checkout' => false,
                    ], [
                        'session_id' => $sessionPromotion->session_id,
                        'class_id' => $sessionPromotion->class_id,
                        'session_promotion_id' => $sessionPromotion->session_promotion_id,
                        'event_transaction_id' => $eventTransaction->id,
                        'price_before_promo' => $sessionPromotion->price,
                        'price_after_promo' => $sessionPromotion->promotion_after_promo,
                        'code' => $this->generateRandomCode(),
                        'price' => $price_with_tax,
                        'tax' => $event->tax,
                        'tax_value' => $tax_value,
                    ]);

                    $participants->push($participant);
                }
            }

            $this->updateEventTransactionTotals($eventTransaction->id);

            $totalPrice = $participants->sum('price');

            if ($totalPrice != $eventTransactionData['total_price']) {
                throw new Exception('Total price does not match the expected total price.');
            }

            $eventTransaction->update(['total_price' => $totalPrice]);

            DB::commit();
            return $eventTransaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to create tickets: ' . $e->getMessage());
        }
    }

    public function updateParticipantDetails(array $data, string $eventuuid, string $uuid)
    {
        $event = $this->modelEvent::where('uuid', $eventuuid)->first();
        $eventTransaction = $this->getEventTransactionByUuid($uuid);
        $user_id = auth()->id();
        $guest_token = session('guest_token');

        try {
            DB::beginTransaction();

            foreach ($data['participants'] as $participantData) {
                $query = $this->model->where([
                    'id' => $participantData['id'],
                    'event_id' => $event->id,
                    'event_transaction_id' => $eventTransaction->id,
                    'is_checkout' => false,

                ]);

                if ($user_id) {
                    $query->where('user_id', $user_id);
                } elseif ($guest_token) {
                    $query->where('guest_token', $guest_token);
                }

                $participant = $query->first();

                if ($participant) {

                    $is_free = $data['type'] == 'free' ? true : false;
                    $is_checkout = true;

                    $participant->update([
                        'fullName' => $participantData['fullName'],
                        'email' => $participantData['email'],
                        'phone' => $participantData['phone'],
                        'is_free' => $is_free,
                        'is_checkout' => $is_checkout,
                    ]);

                    $participantSession = $participant->session()->lockForUpdate()->first();
                    if ($participantSession) {
                        $participantSession->decrement('quota');
                    } else {
                        throw new Exception('Session not found for participant.');
                    }
                } else {
                    throw new Exception("Participant not found for ID: {$participantData['id']}");
                }
            }

            $eventTransaction->update([
                'is_free' => $data['type'] == 'free' ? true : false,
                'is_checkout' => true
            ]);


            $trans = Transaction::create([
                'user_id' => $user_id,
                'uuid' => Uuid::uuid4()->toString(),
                'event_transaction_id' => $eventTransaction->id,
                'type' => 'manual',
                'status' => 'paid',
                'channel' => $data['type'] == 'free' ? 'free' : 'cash',
                'transaction_number' => $this->generateTransactionNumber(),
                'total_price' => $data['type'] == 'free' ? 0 : $eventTransaction->total_after_promo ?? $eventTransaction->total_price,
                'billing_date' => now()->format('Y-m-d H:i:s'),
                'billing_due_date' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
                'url' => 'https://api.purwantara.id/v1/payment-link',
                'billing_notes' => 'Pembayaran Event (' . $event->name . '-' . $eventTransaction->code_booking . ')',
            ]);

            // Dispatch payment email
            foreach ($data['participants'] as $participantData) {
                $participant = $this->model->where([
                    'id' => $participantData['id'],
                    'event_id' => $event->id,
                    'event_transaction_id' => $eventTransaction->id,
                    'is_checkout' => true,
                ])->first();

                if ($participant) {
                    SendPaymentEmail::dispatch($participant);
                }
            }

            DB::commit();

            $updateEventTransaction = $this->eventTransactionModel->with(['participants', 'participants.sessionPromotionView'])
                ->where('id', $eventTransaction->id)
                ->first();

            $this->handleResourceNotExist($updateEventTransaction);

            return $updateEventTransaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to update participant details: ' . $e->getMessage());
        }
    }

    public function getAllParticipant(string $eventUuid)
    {
        $event = $this->getEventByUuid($eventUuid);
        $this->handleResourceNotExist($event);

        $userId = auth()->id();
        $guestToken = session('guest_token');

        $participants = $this->getParticipantsQuery($event->id, $userId, $guestToken)->get();

        if ($participants->isEmpty()) {
            throw new Exception('Participant is Empty.');
        }

        foreach ($participants as $participant) {
            $view = SessionPromotionView::where('session_id', $participant->session_id)->first();
            if ($view) {
                $this->updateParticipantPrice($participant, $view, $event);
            }
        }

        return $participants;
    }

    private function handleGuestToken(&$data)
    {
        if (!auth()->check()) {
            $guest_token = session()->get('guest_token', bin2hex(random_bytes(16)));
            session()->put('guest_token', $guest_token);
            $data['guest_token'] = $guest_token;
        } else {
            $data['guest_token'] = null;
        }
    }

    private function getEventByUuid(string $eventUuid)
    {
        $event = $this->modelEvent::where('uuid', $eventUuid)->first();
        $this->handleResourceNotExist($event, 'Event Not Found.');
        return $event;
    }
    private function generateRandomCode(): string
    {
        $numbers = substr(str_shuffle('0123456789'), 0, 5);
        $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 5);
        return $numbers . $letters;
    }
    private function generateRandomCodeBooking(): string
    {
        $numbers = substr(str_shuffle('0123456789'), 0, 7);
        $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 8);
        return $numbers . $letters;
    }

    private function calculatePriceWithTax($price, $tax)
    {
        $tax_value = $price * ($tax / 100);
        return [$price + $tax_value, $tax_value];
    }

    private function getEventTransactionByUuid(string $uuid)
    {
        $eventTransaction = $this->eventTransactionModel->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($eventTransaction);
        return $eventTransaction;
    }

    private function updateEventTransactionTotals($eventTransactionId)
    {
        $totalPrice = $this->model->where('event_transaction_id', $eventTransactionId)->sum('price');
        $totalTax = $this->model->where('event_transaction_id', $eventTransactionId)->sum('tax_value');

        $eventTransaction = $this->eventTransactionModel->find($eventTransactionId);
        $eventTransaction->total_price = $totalPrice;
        $eventTransaction->total_tax = $totalTax;
        $eventTransaction->save();
    }

    private function generateTransactionNumber()
    {
        do {
            $transaction = str_pad(mt_rand(1, 999999999999999), 15, '0', STR_PAD_LEFT);
        } while (Transaction::where('transaction_number', $transaction)->exists());

        return $transaction;
    }

    private function getParticipantsQuery($eventId, $userId, $guestToken)
    {
        return $this->model->with(['session', 'eventTransaction'])
            ->where('event_id', $eventId)
            ->where('is_checkout', false)
            ->when($userId, fn($q) => $q->where('user_id', $userId), fn($q) => $q->where('guest_token', $guestToken));
    }

    private function updateParticipantPrice($participant, $view, $event)
    {
        $price = $view->promotion_after_promo ?? $view->price;
        $tax = $event->tax;
        [$price_with_tax, $tax_value] = $this->calculatePriceWithTax($price, $tax);

        if ($view->session_promotion_id != null && $view->promotion_quota > 0) {
            $participant->update([
                'session_promotion_id' => $view->session_promotion_id,
                'price_before_promo' => $view->price,
                'price_after_promo' => $view->promotion_after_promo,
                'price' => $price_with_tax,
                'tax' => $tax,
                'tax_value' => $tax_value,
            ]);
        } elseif ($view->promotion_quota <= 0) {
            $price = $participant->price_before_promo;
            [$price_with_tax, $tax_value] = $this->calculatePriceWithTax($price, $tax);

            $participant->update([
                'session_promotion_id' => $view->session_promotion_id,
                'price_after_promo' => null,
                'price' => $price_with_tax,
                'tax' => $tax,
                'tax_value' => $tax_value,
            ]);
        }
    }


    public function destroyTicket(string $uuid)
    {
        $result = $this->findByUuid($uuid);

        try {
            DB::beginTransaction();

            $result->session()->increment('quota');

            $result->delete();

            if ($result->eventTransaction) {
                // Hapus semua transactions terkait jika ada
                $result->eventTransaction->transactions()->delete();

                // Hapus event transaction itu sendiri
                $result->eventTransaction->delete();
            }

            DB::commit();

            return $result;
        } catch (Exception $e) {
            DB::rollBack();

            throw new Exception('Failed to delete tickets: ' . $e->getMessage());
        }
    }
}
