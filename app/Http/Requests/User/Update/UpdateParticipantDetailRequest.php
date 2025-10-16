<?php

namespace App\Http\Requests\User\Update;

use App\Models\Event;
use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Foundation\Http\FormRequest;

class UpdateParticipantDetailRequest extends FormRequest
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
        $event = Event::where('slug', $this->route('slug'))->first();
        $this->handleResourceNotExist($event);

        $eventTransaction = EventTransaction::where('uuid', $this->route('uuid'))
            ->where('event_id', $event->id)
            ->first();
        $this->handleResourceNotExist($eventTransaction, 'Mismatch between Event and Event Transaction. Please check the slug and uuid.');

        $rules = [
            'is_group' => 'required|boolean',
            'participants' => 'required|array',
        ];

        // Base participant rules
        $participantRules = [
            'participants.*.id' => 'required|exists:participants,id',
            'participants.*.fullName' => 'required|string|max:255',
            'participants.*.email' => 'required|email|max:255',
            'participants.*.country_code' => 'required|string|max:2',
            'participants.*.phone' => 'required|string|max:20',
        ];

        if ($event->is_domicile) {
            $participantRules['participants.*.domicile'] = 'required|string|max:255';
        }

        $rules = array_merge($rules, $participantRules);

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'is_group' => 'order type',
            'participants' => 'participant',
            'participants.*.id' => 'participant ID',
            'participants.*.domicile' => 'domicile',
            'participants.*.fullName' => 'full name',
            'participants.*.email' => 'email address',
            'participants.*.country_code' => 'country code',
            'participants.*.phone' => 'phone number',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'participants.size' => 'For group orders, only one participant data is required.',
            'participants.*.id.required' => 'Participant ID is required for individual updates.',
        ];
    }
}
