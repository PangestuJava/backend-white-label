<?php

namespace App\Services\User;

use Carbon\Carbon;
use App\Models\Event;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class UserGetService.
 */
class UserGetService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(Event $event)
    {
        $this->model = $event;
    }

    public function eventDate(string $uuid)
    {
        // Ambil event berdasarkan UUID
        $event = $this->model->where('uuid', $uuid)->first();

        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        $dates = [];
        $startDate = Carbon::parse($event->date);
        $endDate = Carbon::parse($event->due_date);

        // Jika due_date lebih besar dari date, generate semua tanggal diantara keduanya
        if ($endDate->gt($startDate)) {
            $currentDate = $startDate;
            $dayCount = 1;

            while ($currentDate->lte($endDate)) {
                $dates[] = [
                    'value' => $currentDate->format('Y-m-d'),
                    'label' => 'Day ' . $dayCount . ' (' . $currentDate->format('d/m/y') . ')'
                ];
                $currentDate->addDay();
                $dayCount++;
            }
        } else {
            // Jika hanya satu tanggal, tambahkan satu entri
            $dates[] = [
                'value' => $startDate->format('Y-m-d'),
                'label' => 'Day 1 (' . $startDate->format('d/m/y') . ')'
            ];
        }

        return $dates;
    }
}
