<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class YouTubeOrTikTok implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $youtubePattern = '/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/';
        $tiktokPattern = '/^(https?:\/\/)?(www\.)?tiktok\.com\/.+$/';

        if (!preg_match($youtubePattern, $value) && !preg_match($tiktokPattern, $value)) {
            $fail('The :attribute must be a valid YouTube or TikTok URL.');
        }
    }
}
