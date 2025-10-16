<?php

namespace App\Http\Requests\Company\Update;

use App\Models\EventVoucher;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEventVoucherRequest extends FormRequest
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
        $uuid = $this->route('uuid');
        $eventVoucher = EventVoucher::where('uuid', $uuid)->first();

        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:nominal,percent',
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('event_vouchers', 'code')->ignore($eventVoucher->id ?? null),
            ],
            'value' => 'required|integer|min:1',
            'quota' => 'required|integer|min:1',
            'date' => 'required|date|before_or_equal:due_date',
            'due_date' => 'required|date|after_or_equal:date',
            'sessions' => ['required', 'array', 'min:1'],
            'sessions.*' => ['required', 'exists:sessions,id'],
        ];
    }
}
