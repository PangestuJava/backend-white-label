<?php

namespace App\Http\Requests\Company\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuyTicketRequest extends FormRequest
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
            'total_price' => ['required', 'numeric', 'min:0'],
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
            'total_price' => 'total price',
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
            'total_price.required' => 'Total price is required.',
            'total_price.numeric' => 'Total price must be a valid number.',
            'total_price.min' => 'Total price must be at least 0.',
        ];
    }
}
