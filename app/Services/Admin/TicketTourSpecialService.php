<?php

namespace App\Services\Admin;

use App\Models\TicketTour;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Models\TicketTourHasQuota;
use App\Traits\Http\HasHttpResponse;

/**
 * Class TicketTourSpecialService.
 */
class TicketTourSpecialService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model, $ticketTour;

    public function __construct(TicketTour $ticketTour, TicketTourHasQuota $ticketTourHasQuota)
    {
        $this->ticketTour = $ticketTour;

        $this->model = $ticketTourHasQuota;
    }

    public function searchTicketSpecial(string $uuid, array $relation = [], int $perPage = 10, ?string $startDate = null, ?string $endDate = null)
    {
        $ticket = $this->ticketTour->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($ticket);

        $queryBuilder = $this->model->where('ticket_tour_id', $ticket->id)->with($relation);

        if ($startDate) {
            $queryBuilder->whereDate('date', '>=', $startDate);
        }
        if ($endDate) {
            $queryBuilder->whereDate('date', '<=', $endDate);
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function updateTicketSpecial(int $id, array $data)
    {
        $ticketSpecial = $this->model->findOrFail($id);
        $ticketSpecial->update($data);

        return $ticketSpecial;
    }
}
