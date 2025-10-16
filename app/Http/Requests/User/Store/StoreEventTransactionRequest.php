<?php

namespace App\Http\Requests\User\Store;

use App\Models\EventTransaction;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventTransactionRequest extends FormRequest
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
        $rules = [];

        $rules['total_price'] = ['required', 'numeric'];

        if ($this->input('total_price') != 0) {
            $rules['channel_setting_id'] = ['required', 'exists:channel_settings,uuid'];
        }

        return $rules;
    }
}
