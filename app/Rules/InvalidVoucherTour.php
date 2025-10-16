<?php

namespace App\Rules;

use Closure;
use Carbon\Carbon;
use App\Models\Tour;
use App\Models\TourVoucher;
use App\Models\TourVoucherTicket;
use Illuminate\Contracts\Validation\ValidationRule;

class InvalidVoucherTour implements ValidationRule
{
    protected $slug;

    protected $ticketIds;

    public function __construct($slug, $ticketIds)
    {
        $this->slug = $slug;
        $this->ticketIds = is_array($ticketIds) ? $ticketIds : [];
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $tour = Tour::where('slug', $this->slug)->first();
        if (!$tour) {
            $fail('Tour not found.');
            return;
        }

        $voucher = TourVoucher::where('tour_id', $tour->id)
            ->whereRaw('BINARY code = ?', [$value])
            ->first();

        if (!$voucher) {
            $fail('The voucher code you entered is incorrect or not applicable to this tour.');
            return;
        }

        $validTicket = false;

        foreach ($this->ticketIds as $ticketId) {
            $voucherTicket = TourVoucherTicket::where('tour_voucher_id', $voucher->id)
                ->where('ticket_tour_id', $ticketId)
                ->first();

            if ($voucherTicket) {
                $validTicket = true;
                break;
            }
        }


        if (!$voucherTicket) {
            $fail('The voucher is not applicable for the selected ticket.');
            return;
        }

        $currentDate = now();
        if ($voucher->date > $currentDate) {
            $fail('The voucher code is not valid yet.');
            return;
        }

        if (Carbon::parse($voucher->due_date)->endOfDay() < $currentDate) {
            $fail('The voucher code has expired.');
            return;
        }

        if ($voucher->quota <= 0) {
            $fail('The voucher quota has been exhausted.');
        }
    }
}
