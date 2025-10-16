<?php

namespace App\Services\Admin;

use App\Models\Tour;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Models\TourParticipant;
use App\Models\TourTransaction;
use App\Traits\Http\HasHttpResponse;

/**
 * Class TourParticipantService.
 */
class TourParticipantService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    protected $modelTour;

    public function __construct(TourTransaction $tourTransaction, Tour $tour)
    {
        $this->model = $tourTransaction;

        $this->modelTour = $tour;
    }

    public function searchParticipant(?string $query, string $uuid, array $relations = [], int $perPage = 10, ?string $bookingStatus = null, ?int $ticketTourId = null, ?string $startDate = null, ?string $endDate = null)
    {
        $tour = $this->modelTour->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($tour);

        $queryBuilder = $this->model->where('tour_id', $tour->id)
            ->where('is_checkout', true)
            ->whereHas('tourParticipants', function ($query) {
                $query->where('is_checkout', true);
            })
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid');
                $query->where('channel', '!=', null);
            })
            ->with($relations)
            ->latest();

        // search
        if ($query) {
            $queryBuilder->where(function ($q) use ($query) {
                $q->where('code_booking', 'like', '%' . $query . '%')
                    ->orWhereHas('tourParticipants', function ($tourParticipants) use ($query) {
                        $tourParticipants->where('full_name', 'like', '%' . $query . '%')
                            ->orWhere('email', 'like', '%' . $query . '%')
                            ->orWhere('phone', 'like', '%' . $query . '%')->first();
                    })
                    ->orWhereHas('tourVoucher', function ($tourVoucher) use ($query) {
                        $tourVoucher->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhereHas('transaction', function ($transaction) use ($query) {
                        $transaction->where('channel', 'like', '%' . $query . '%');
                    });
            });
        }

        if ($bookingStatus) {
            $queryBuilder->where('booking_status', $bookingStatus);
        }

        if ($ticketTourId) {
            $queryBuilder->where('ticket_tour_id', $ticketTourId);
        }

        if ($startDate && $endDate) {
            $queryBuilder->whereBetween('date_booking', [$startDate, $endDate]);
        }

        return $queryBuilder->paginate($perPage);
    }
}
