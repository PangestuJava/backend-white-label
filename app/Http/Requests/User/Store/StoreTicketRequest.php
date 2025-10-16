<?php

namespace App\Http\Requests\User\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\SessionPromotionView;

class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sessions' => ['required', 'array', 'min:1'],
            'sessions.*.session_id' => ['required', 'exists:sessions,id'],
            'sessions.*.quantity' => ['required', 'integer', 'min:1'],
            'sessions.*.unit_price' => ['required', 'numeric', 'min:0'],
            'sessions.*.gross_total' => ['required', 'numeric', 'min:0'],
            'grand_price' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sessions' => 'sessions',
            'sessions.*.session_id' => 'session ID',
            'sessions.*.quantity' => 'quantity',
            'sessions.*.unit_price' => 'unit price',
            'sessions.*.gross_total' => 'gross total',
            'grand_price' => 'grand price',
        ];
    }

    /**
     * Get custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'sessions.required' => 'At least one session must be selected.',
            'sessions.*.session_id.required' => 'Session is required.',
            'sessions.*.session_id.exists' => 'The selected session does not exist.',
            'sessions.*.quantity.required' => 'Quantity is required.',
            'sessions.*.quantity.integer' => 'Quantity must be a number.',
            'sessions.*.quantity.min' => 'Quantity must be at least 1.',
            'sessions.*.unit_price.required' => 'Unit price is required.',
            'sessions.*.unit_price.numeric' => 'Unit price must be a valid number.',
            'sessions.*.unit_price.min' => 'Unit price must be at least 0.',
            'sessions.*.gross_total.required' => 'Gross total is required.',
            'sessions.*.gross_total.numeric' => 'Gross total must be a valid number.',
            'sessions.*.gross_total.min' => 'Gross total must be at least 0.',
            'grand_price.required' => 'Grand price is required.',
            'grand_price.numeric' => 'Grand price must be a valid number.',
            'grand_price.min' => 'Grand price must be at least 0.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $this->validateSessionPrices($validator);
            $this->validateGrandPriceCalculation($validator);
        });
    }

    /**
     * Validate session prices against database
     */
    private function validateSessionPrices(Validator $validator): void
    {
        if (!$this->has('sessions')) {
            return;
        }

        foreach ($this->input('sessions', []) as $index => $session) {
            if (!isset($session['session_id']) || !isset($session['unit_price'])) {
                continue;
            }

            $sessionPromotion = SessionPromotionView::where('session_id', $session['session_id'])->first();

            if (!$sessionPromotion) {
                $validator->errors()->add("sessions.{$index}.session_id", 'Session not found in database.');
                continue;
            }

            $dbPrice = $sessionPromotion->promotion_after_promo ?? $sessionPromotion->price;

            // Round both prices to handle currency precision (round to nearest integer)
            $roundedDbPrice = round($dbPrice);
            $roundedInputPrice = round($session['unit_price']);

            if ($roundedInputPrice != $roundedDbPrice) {
                $validator->errors()->add(
                    "sessions.{$index}.unit_price",
                    "Unit price does not match database price. Expected: {$dbPrice}, Got: {$session['unit_price']}"
                );
            }

            // Validate gross_total = unit_price * quantity
            if (isset($session['gross_total']) && isset($session['quantity'])) {
                $expectedGrossTotal = $session['unit_price'] * $session['quantity'];
                // Use rounding for gross total comparison (currency precision)
                $roundedExpected = round($expectedGrossTotal);
                $roundedActual = round($session['gross_total']);

                if ($roundedActual != $roundedExpected) {
                    $validator->errors()->add(
                        "sessions.{$index}.gross_total",
                        "Gross total calculation error. Expected: {$expectedGrossTotal}, Got: {$session['gross_total']}"
                    );
                }
            }
        }
    }

    /**
     * Validate grand_price calculation
     */
    private function validateGrandPriceCalculation(Validator $validator): void
    {
        if (!$this->has('sessions') || !$this->has('grand_price')) {
            return;
        }

        $totalGrossSum = collect($this->input('sessions', []))
            ->sum('gross_total');

        $grandPrice = $this->input('grand_price');

        // Round both values for comparison
        $roundedGrossSum = round($totalGrossSum);
        $roundedGrandPrice = round($grandPrice);

        if ($roundedGrandPrice == $roundedGrossSum) {
            return; // Valid - grand_price = sum of gross_total
        }

        $validator->errors()->add(
            'grand_price',
            "Grand price validation failed. Expected: {$totalGrossSum}, Got: {$grandPrice}"
        );
    }
}
