<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketTourPromotionRequest extends FormRequest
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
            'type' => ['required', 'in:nominal,percent'],
            'value' => [
                'required',
                'integer',
                'min:0',
                Rule::when(request()->input('type') === 'percent', ['max:100']) // Kondisi untuk membatasi 'value' maksimal 100 jika 'type' adalah 'percent'
            ],
            'quota' => ['required', 'integer', 'min:0'],
            'date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:date',
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'Type',
            'value' => 'Value',
            'quota' => 'Quota',
            'date' => 'Date',
            'due_date' => 'Due Date',
        ];
    }
}
