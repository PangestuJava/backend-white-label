<?php

namespace App\Http\Requests\User\Store;

use App\Rules\Auth\ValidUsername;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRegistrationRequest extends FormRequest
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
            'username' => ['required', 'string', 'lowercase', 'max:255', new ValidUsername, 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)->mixedCase()->letters()->numbers()],
            'profession' => ['nullable'],
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable'],
            'last_name' => ['nullable'],
            'gender' => ['required', 'in:male,female,other'],
            'birth_date' => ['required', 'date'],
            'country' => ['required'],
            'city' => ['required'],
            'topic_reference' => ['nullable', 'array', 'max:3'],
            'topic_reference.*' => ['nullable', 'exists:topic_references,id'],
        ];
    }
}
