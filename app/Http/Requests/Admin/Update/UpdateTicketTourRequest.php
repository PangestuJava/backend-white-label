<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketTourRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'type' => ['nullable', 'in:single,multiple'],
            'quota_domestic' => ['required', 'integer', 'min:0'],
            'quota_foreigner' => ['required', 'integer', 'min:0'],
            'price_domestic' => ['required', 'numeric', 'min:50000'],
            'price_foreigner' => ['required', 'numeric', 'min:50000'],
            'dp' => ['required', 'integer', 'min:0', 'max:100'],
            'min_purchase' => ['required', 'integer', 'min:1'],
            'max_purchase' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string']
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Name Ticket Tour',
            'quota_domestic' => 'Quota Domestic',
            'quota_foreigner' => 'Quota Foreigner',
            'price_domestic' => 'Price Domestic',
            'price_foreigner' => 'Price Foreigner',
            'min_purchase' => 'Min Purchase',
            'max_purchase' => 'Max Purchase',
            'description' => 'Description',

        ];
    }
}
