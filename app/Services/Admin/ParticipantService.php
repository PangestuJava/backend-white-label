<?php

namespace App\Services\Admin;

use App\Models\Event;
use App\Models\Participant;
use App\Traits\HasBasicCrud;
use App\Jobs\SendPaymentEmail;
use App\Traits\HasBasicSearch;
use App\Traits\HasRandomCodeAndPriceCalculator;
use App\Traits\Http\HasHttpResponse;
use Carbon\Carbon;

/**
 * Class ParticipantService.
 */
class ParticipantService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasRandomCodeAndPriceCalculator;

    protected $model;

    protected $modelEvent;

    public function __construct(Participant $participant, Event $event)
    {
        $this->model = $participant;

        $this->modelEvent = $event;
    }

    public function searchParticipant(?string $query, string $uuid, array $relations = [], int $sessionId = null, int $classId = null, int $checkIn = null, int $free = null, int $perPage = 10)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $queryBuilder = $this->model->where('event_id', $event->id)
            ->where('is_checkout', true)
            ->where('is_free', false)
            ->whereHas('eventTransaction', function ($query) {
                $query->where('is_checkout', true);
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
                    ->orWhere('phone', 'like', '%' . $query . '%')
                    ->orWhere('domicile', 'like', '%' . $query . '%')
                    ->orWhereHas('eventVoucher', function ($voucherQuery) use ($query) {
                        $voucherQuery->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('eventTransaction', function ($eventTransactionQuery) use ($query) {
                        $eventTransactionQuery->where('code_booking', 'like', '%' . $query . '%');
                    });
            });
        }

        if (!is_null($free)) {
            $queryBuilder->whereHas('eventTransaction', function ($eventTransactionQuery) use ($free) {
                $eventTransactionQuery->whereHas('transactions', function ($transactionQuery) use ($free) {
                    $transactionQuery->where('channel', $free == 1 ? '=' : '!=', 'free');
                });
            });
        }

        if ($sessionId) {
            $queryBuilder->where('session_id', $sessionId);
        }

        if ($classId) {
            $queryBuilder->where('class_id', $classId);
        }

        if (!is_null($checkIn)) {
            $queryBuilder->where('check_in', $checkIn ? '!=' : '=', null);
        }

        return $queryBuilder->paginate($perPage);
    }

    public function resendEmail(string $email, string $uuid, string $uuidParticipant)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $participant = $this->model->where('event_id', $event->id)
            ->where('uuid', $uuidParticipant)
            ->first();

        $this->handleResourceNotExist($participant);

        $participant->email = $email;
        $participant->code = $this->generateRandomCode();
        $participant->save();

        dispatch(new SendPaymentEmail($participant));

        return $participant;
    }

    public function deleteParticipant(string $uuid, string $uuidParticipant)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        $participant = $this->model->where('event_id', $event->id)
            ->where('uuid', $uuidParticipant)
            ->first();
        $this->handleResourceNotExist($participant);

        $this->handleErrorCondition($participant->deleted_at, 'This participant has already been deleted.');

        $participant->deleted_at = Carbon::now();
        $participant->code = $this->generateRandomCode();
        $participant->save();

        return $participant;
    }

    public function restoreParticipant(string $uuid, string $uuidParticipant)
    {
        $event = $this->modelEvent->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        $participant = $this->model->where('event_id', $event->id)
            ->where('uuid', $uuidParticipant)
            ->first();
        $this->handleResourceNotExist($participant);

        $this->handleErrorCondition(!$participant->deleted_at, 'This participant has already been restore.');

        $participant->deleted_at = null;
        $participant->code = $this->generateRandomCode();
        $participant->save();

        dispatch(new SendPaymentEmail($participant));

        return $participant;
    }
}
