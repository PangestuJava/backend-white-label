<?php

namespace App\Http\Requests\Admin\Index;

use Illuminate\Foundation\Http\FormRequest;

class IndexTourParticipantRequest extends FormRequest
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
            'booking_status'     => 'nullable|string|max:255',
            'ticket_tour_id'   => 'nullable|integer|exists:ticket_tours,id',
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ];
    }
}
