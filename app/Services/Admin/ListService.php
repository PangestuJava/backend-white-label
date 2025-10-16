<?php

namespace App\Services\Admin;

use Carbon\Carbon;
use App\Models\Fee;
use App\Models\Tour;
use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use App\Models\TicketTour;
use App\Models\BusinessType;
use App\Traits\HasBasicCrud;
use App\Models\ProductCategory;
use App\Models\TourTransaction;
use App\Traits\Http\HasHttpResponse;

/**
 * Class ListService.
 */
class ListService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $tour;

    protected $businessType;

    protected $tourTransaction;

    protected $fee;

    protected $productCategory;

    protected $event;

    protected $session;

    protected $classes;

    public function __construct(TicketTour $tickeTicketTour, Tour $tour, BusinessType $businessType, TourTransaction $tourTransaction, Fee $fee, ProductCategory $productCategory, Event $event, Session $session, Classes $classes)
    {
        $this->model = $tickeTicketTour;

        $this->tour = $tour;

        $this->businessType = $businessType;

        $this->tourTransaction = $tourTransaction;

        $this->fee = $fee;

        $this->productCategory = $productCategory;

        $this->event = $event;

        $this->session = $session;

        $this->classes = $classes;
    }

    public function getMyTicketTour(string $uuid)
    {
        $tour = $this->tour->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($tour);

        $ticketTours = $this->model->where('tour_id', $tour->id)->get();

        return $ticketTours->map(function ($ticket) {
            return [
                'value' => $ticket->id,
                'label' => $ticket->name,
            ];
        });
    }

    public function getBusinessTypes()
    {
        $businessType = $this->businessType->get();

        return $businessType->map(function ($type) {
            return [
                'value' => $type->id,
                'label' => $type->name,
            ];
        });
    }

    public function getTourParticipant(string $uuid)
    {
        $tour = $this->tour->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($tour);

        $tourTransactions = $this->tourTransaction->where('tour_id', $tour->id)->get();

        return $tourTransactions->map(function ($tourTransaction) {
            return [
                'value' => $tourTransaction->date_booking,
                'label' => $tourTransaction->code_booking,
            ];
        });
    }

    public function getFeeEvent()
    {
        $fees = $this->fee->where('type', 'event')->get();

        return $fees->map(function ($fee) {
            return [
                'value' => $fee->id,
                'label' => $fee->name . ' (Rp ' . number_format($fee->value, 0, ',', '.') . ')',
            ];
        });
    }

    public function getProductCategory()
    {
        $category = $this->productCategory->get();

        return $category->map(function ($cat) {
            return [
                'value' => $cat->id,
                'label' => $cat->name,
            ];
        });
    }

    public function getMySessions(string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $sessions = $this->session->where('event_id', $event->id)->get();

        return $sessions->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getMyClasses(string $uuid, array $relations = [])
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $classes = $this->classes->where('event_id', $event->id)->get();

        return $classes->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function eventDateId(int $classId)
    {
        // Ambil class berdasarkan ID
        $class = Classes::find($classId);

        $this->handleResourceNotExist($class);

        // Ambil semua sesi yang terkait dengan kelas ini
        $sessions = $class->sessions;

        // Mengambil tanggal unik dari sesi-sesi tersebut
        $dates = $sessions->pluck('date')->unique()->sort()->values()->map(function ($date, $index) {
            $carbonDate = Carbon::parse($date);
            return [
                'value' => $carbonDate->format('Y-m-d'),
                'label' => 'Day ' . ($index + 1),
            ];
        })->values();

        return $dates;
    }
}
