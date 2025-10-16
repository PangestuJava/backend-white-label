<?php

namespace App\Http\Requests\User\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderGroupRequest extends FormRequest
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
            'id' => ['nullable'],
            'class_id' => ['required'],
            'session_id' => ['required'],
            'fullName' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'numeric', 'digits_between:10,12'],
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
            'id' => 'id',
            'class_id' => 'Class',
            'session_id' => 'Session',
            'fullName' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
        ];
    }
}
