<?php

namespace App\Rules;

use Closure;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\EventVoucher;
use App\Models\EventVoucherSession;
use Illuminate\Contracts\Validation\ValidationRule;

class InvalidVoucher implements ValidationRule
{
    protected $slug;
    protected $sessionIds;

    public function __construct($slug, $sessionIds)
    {
        $this->slug = $slug;
        $this->sessionIds = is_array($sessionIds) ? $sessionIds : [];
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $event = Event::where('slug', $this->slug)->first();
        if (!$event) {
            $fail('Event not found.');
            return;
        }

        $voucher = EventVoucher::where('event_id', $event->id)
            ->whereRaw('BINARY code = ?', [$value])
            ->first();

        if (!$voucher) {
            $fail('The voucher code you entered is incorrect or not applicable to this event.');
            return;
        }

        $validSession = false;

        foreach ($this->sessionIds as $sessionId) {
            $voucherSession = EventVoucherSession::where('event_voucher_id', $voucher->id)
                ->where('session_id', $sessionId)
                ->first();

            if ($voucherSession) {
                $validSession = true;
                break;
            }
        }

        if (!$voucherSession) {
            $fail('The voucher is not applicable for the selected session.');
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
