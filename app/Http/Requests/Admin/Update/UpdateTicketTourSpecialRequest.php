<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketTourSpecialRequest extends FormRequest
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
            'special_quota_domestic' => 'nullable|integer|min:0',
            'special_quota_foreigner' => 'nullable|integer|min:0',
            'special_price_domestic' => 'nullable|numeric|min:0',
            'special_price_foreigner' => 'nullable|numeric|min:0',
        ];
    }
}
