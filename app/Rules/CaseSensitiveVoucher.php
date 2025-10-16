<?php

namespace App\Rules;

use Closure;
use App\Models\EventVoucher;
use Illuminate\Contracts\Validation\ValidationRule;

class CaseSensitiveVoucher implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        // Cek keberadaan kode voucher secara case-sensitive
        $exists = EventVoucher::whereRaw('BINARY `code` = ?', [$value])->exists();

        if (!$exists) {
            $fail('The :attribute is invalid.');
        }
    }
}
