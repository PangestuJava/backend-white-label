<?php

namespace App\Http\Requests\User\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRatingRequest extends FormRequest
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
            'unit_id' => 'required|integer',
            'user_id' => 'required|integer',
            'rate' => 'required|numeric|min:0|max:5',
            'is_recommend' => 'required|boolean',
            'is_private' => 'required|boolean',
            'review' => 'nullable|string',
            'title_review' => 'nullable|string',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function attributes(): array
    {
        return [
            'unit_id' => 'Unit',
            'user_id' => 'User',
            'rate' => 'Rate',
            'is_recommend' => 'Recommend',
            'is_private' => 'Private',
            'review' => 'Review',
            'title_review' => 'Title Review',
        ];
    }
}