<?php

namespace App\Http\Requests\User\Update;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileUserRequest extends FormRequest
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
        $uuid = auth()->user()->uuid;;
        $user = User::where('uuid', $uuid)->first();

        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'username' => 'required|string|lowercase|' . Rule::unique('users', 'username')->ignore($user->id ?? null),
            'email' => 'required|string|lowercase|max:255|' . Rule::unique('users', 'email')->ignore($user->id ?? null) . '|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'country' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'profession' => 'required|string',
            'reference' => ['required', 'array', 'max:3'],
            'reference.*' => ['exists:topic_references,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'username' => 'Username',
            'email' => 'Email',
            'phone' => 'phone',
            'gender' => 'Gender',
            'birth_date' => 'Birth Date',
            'country' => 'Country',
            'city' => 'City',
            'image' => 'Image',
            'profession' => 'Profession',
            'reference.*' => 'Reference'
        ];
    }
}
