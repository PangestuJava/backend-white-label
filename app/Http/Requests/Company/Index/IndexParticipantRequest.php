<?php

namespace App\Http\Requests\Company\Index;

use Illuminate\Foundation\Http\FormRequest;

class IndexParticipantRequest extends FormRequest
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
            'search'     => 'nullable|string|max:255',
            'session_id' => 'nullable|integer|exists:sessions,id',
            'class_id'   => 'nullable|integer|exists:classes,id',
            'check_in'   => 'nullable|in:1,0',
            'free' => 'nullable|boolean',
        ];
    }
}
