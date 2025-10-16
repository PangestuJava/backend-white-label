<?php

namespace App\Http\Requests\Admin\Store;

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
            'fullName' => ['required'],
            'phone' => ['required', 'numeric', 'digits_between:10,15'],
            'email' => ['required', 'email', 'max:255'],
            'type' => ['required', 'in:cash,free'],
            'class_id' => ['required'],
            'session_id' => ['required'],
        ];
    }

    public function attributes(): array
    {
        return [
            'fullName' => 'fUll name',
            'class_id' => 'class name',
            'session_id' => 'session name',
        ];
    }
}
