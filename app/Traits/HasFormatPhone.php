<?php

namespace App\Traits;

use App\Models\Country;


trait HasFormatPhone
{
    /**
     * Format a phone number by removing non-numeric characters and adjusting for country dial code.
     *
     * @param string $phone The phone number to format.
     * @param string $countryCode The country code (e.g., 'US', 'ID') to determine the dial code.
     * @return string The formatted phone number without the dial code or leading zero.
     * @throws \Exception If the country code is not found in the central database.
     */
    public function formatPhoneNumber(string $phone, string $countryCode): string
    {
        $country = Country::where('code', $countryCode)->first();
        $this->handleResourceNotExist($country);

        $dialCode = $country->dial_code;
        $cleanedPhone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($cleanedPhone, $dialCode)) {
            $cleanedPhone = substr($cleanedPhone, strlen($dialCode));
        }

        if (substr($cleanedPhone, 0, 1) === '0') {
            $cleanedPhone = substr($cleanedPhone, 1);
        }

        return $cleanedPhone;
    }
}
