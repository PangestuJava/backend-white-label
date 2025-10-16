<?php

namespace Database\Seeders\Data;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        function getDatesFromRange($start, $end)
        {
            $dates = [];
            $current = strtotime($start);
            $end = strtotime($end);

            while ($current <= $end) {
                $dates[] = date('Y-m-d', $current);
                $current = strtotime("+1 day", $current);
            }

            return $dates;
        }

        for ($eventId = 1; $eventId <= 20; $eventId++) {
            $event = Event::find($eventId);

            if (!$event) {
                continue; // skip if event not found
            }

            $vipClass = Classes::where('event_id', $eventId)->where('name', 'VIP')->first();
            $allDayPassClass = Classes::where('event_id', $eventId)->where('name', 'All Day Pass')->first();
            $regulerClass = Classes::where('event_id', $eventId)->where('name', 'Reguler')->first();

            if ($vipClass) {
                for ($i = 0; $i < 3; $i++) {
                    Session::create([
                        'classes_id' => $vipClass->id,
                        'name' => 'VIP',
                        'description' => 'Exclusive VIP access.',
                        'quota' => 500,
                        'price' => 100000,
                        'time' => '08:00',
                        'due_time' => '12:00',
                        'date' => Carbon::parse($event->date)->addDays($i)->format('Y-m-d'),
                    ]);
                }
            }

            if ($allDayPassClass) {
                for ($i = 0; $i < 3; $i++) {
                    Session::create([
                        'classes_id' => $allDayPassClass->id,
                        'name' => 'All Day Pass',
                        'description' => 'Access for the entire day.',
                        'quota' => 500,
                        'price' => 80000,
                        'time' => '08:00',
                        'due_time' => '12:00',
                        'date' => Carbon::parse($event->date)->addDays($i)->format('Y-m-d'),
                    ]);
                }
            }

            if ($regulerClass) {
                for ($i = 0; $i < 3; $i++) {
                    for ($j = 1; $j <= 4; $j++) {
                        Session::create([
                            'classes_id' => $regulerClass->id,
                            'name' => 'Sesi ' . $j,
                            'description' => 'Regular session ' . $j,
                            'quota' => 100,
                            'price' => 50000,
                            'time' => '07:00',
                            'due_time' => '10:00',
                            'date' => Carbon::parse($event->date)->addDays($i)->format('Y-m-d'),
                        ]);
                    }
                }
            }
        }
    }
}
