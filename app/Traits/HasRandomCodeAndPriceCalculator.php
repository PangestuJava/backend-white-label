<?php

namespace App\Traits;

use App\Models\Transaction;

trait HasRandomCodeAndPriceCalculator
{
    /**
     * Generate a random booking code with 7 digits and 8 letters.
     *
     * @return string
     */
    private function generateRandomCodeBooking(): string
    {
        $numbers = substr(str_shuffle('0123456789'), 0, 7);
        $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 8);
        return $numbers . $letters;
    }

    /**
     * Generate a random code with 5 digits and 5 letters.
     *
     * @return string
     */
    private function generateRandomCode(): string
    {
        $numbers = substr(str_shuffle('0123456789'), 0, 5);
        $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 5);
        return $numbers . $letters;
    }

    /**
     * Calculate the price with tax.
     *
     * @param float $price
     * @param float $tax
     * @return array [total price with tax, tax value]
     */
    private function calculatePriceWithTax($price, $tax)
    {
        $tax_value = $price * ($tax / 100);
        return [$price + $tax_value, $tax_value];
    }

    /**
     * Generate a unique transaction number.
     *
     * This function generates a random 15-digit transaction number.
     * It ensures the transaction number is unique by checking its existence in the database.
     *
     * @return string A unique 15-digit transaction number
     */
    private function generateTransactionNumber()
    {
        do {
            $transaction = str_pad(mt_rand(1, 999999999999999), 15, '0', STR_PAD_LEFT);
        } while (Transaction::where('transaction_number', $transaction)->exists());

        return $transaction;
    }
}
