<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRatingRequest extends FormRequest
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
            // 'is_private' => 'nullable|boolean',
            'status' => 'required|string|in:ACTIVE,NON_ACTIVE,NEED_REVIEW',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'Review Status',
        ];
    }
}