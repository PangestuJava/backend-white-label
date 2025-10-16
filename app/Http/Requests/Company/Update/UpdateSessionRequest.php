<?php

namespace App\Http\Requests\Company\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSessionRequest extends FormRequest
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
            'classes_id' => ['required', 'exists:classes,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'quota' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'time' => ['required', 'date_format:H:i'],
            'due_time' => ['required', 'date_format:H:i', 'after:time'],
            'date' => ['required', 'date'],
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
            'classes_id' => 'class',
            'name' => 'name',
            'description' => 'description',
            'quota' => 'quota',
            'price' => 'price',
            'time' => 'time',
            'due_time' => 'due time',
        ];
    }
}
