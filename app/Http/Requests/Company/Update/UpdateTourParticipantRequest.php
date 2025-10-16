<?php

namespace App\Http\Requests\Company\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTourParticipantRequest extends FormRequest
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
            'booking_status' => 'required|string|in:waiting,booked,cancel',
        ];
    }
}
