<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminParticipantDetailRequest extends FormRequest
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
            'participants' => 'required|array',
            'participants.*.id' => 'required|exists:participants,id',
            'participants.*.fullName' => 'required|string|max:255',
            'participants.*.email' => 'required|email|max:255',
            'participants.*.phone' => 'required|numeric|digits_between:10,12',
            'type' => ['required', 'in:cash,free'],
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
            'participants' => 'participant',
            'participants.*.id' => 'participant ID',
            'participants.*.fullName' => 'full name',
            'participants.*.email' => 'email address',
            'participants.*.phone' => 'phone number',
        ];
    }
}
