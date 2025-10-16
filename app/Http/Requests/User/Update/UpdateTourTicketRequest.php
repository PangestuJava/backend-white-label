<?php

namespace App\Http\Requests\User\Update;

use Exception;
use App\Models\Tour;
use App\Models\TourTransaction;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTourTicketRequest extends FormRequest
{
    use HasHttpResponse;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function getBasePath(): string
    {
        return url()->current();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tour = Tour::where('slug', $this->route('slug'))->first();
        $this->handleResourceNotExist($tour);

        $tourTransaction = TourTransaction::where('uuid', $this->route('uuid'))
            ->where('tour_id', $tour->id)
            ->first();

        $this->handleResourceNotExist($tourTransaction, 'Mismatch between Tour and Tour Transaction. Please check the slug and uuid.');

        $rules = [
            'type' => ['required', 'in:single,group'],
        ];

        if ($this->input('type') === 'single') {
            $rules['participants'] = 'required|array|min:1|size:' . $tourTransaction->total_ticket;
            $rules['participants.*.id'] = 'required|exists:tour_participants,id';
            $rules['participants.*.citizenship'] = 'required|string|max:255';
            $rules['participants.*.full_name'] = 'required|string|max:255';
            $rules['participants.*.email'] = ['required', 'string', 'lowercase', 'email', 'max:255'];
            $rules['participants.*.phone'] = 'required|numeric|digits_between:10,12';

            if ($tour->is_identity) {
                $rules['participants.*.identity'] = 'required|numeric';
            }
            if ($tour->is_birth_date) {
                $rules['participants.*.birth_date'] = 'required|date';
            }
            if ($tour->is_gender) {
                $rules['participants.*.gender'] = 'required|in:male,female';
            }
        } elseif ($this->input('type') === 'group') {
            $rules['id'] = 'required|exists:tour_participants,id';
            $rules['citizenship'] = 'required|string|max:255';
            $rules['full_name'] = 'required|string|max:255';
            $rules['email'] = ['required', 'string', 'lowercase', 'email', 'max:255'];
            $rules['phone'] = 'required|string|digits_between:10,12';

            if ($tour->is_identity) {
                $rules['identity'] = 'required|numeric';
            }
            if ($tour->is_birth_date) {
                $rules['birth_date'] = 'required|date';
            }
            if ($tour->is_gender) {
                $rules['gender'] = 'required|in:male,female';
            }
        }

        return $rules;
    }
}
