<?php

namespace App\Http\Requests\Company\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventVoucherRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'type' => 'required|in:nominal,percent',
            'code' => 'required|string|max:255|unique:event_vouchers,code',
            'value' => 'required|integer|min:1',
            'quota' => 'required|integer|min:1',
            'date' => 'required|date|before_or_equal:due_date',
            'due_date' => 'required|date|after_or_equal:date',
            'sessions' => ['required', 'array', 'min:1'],
            'sessions.*' => ['required', 'exists:sessions,id'],
        ];
    }
}
