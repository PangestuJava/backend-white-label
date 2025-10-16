<?php

namespace App\Http\Requests\User\Store;

use App\Models\EventTransaction;
use App\Models\Participant;
use App\Rules\InvalidVoucher;
use App\Rules\CaseSensitiveVoucher;
use Illuminate\Foundation\Http\FormRequest;

class StoreRedeemCodeRequest extends FormRequest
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
            'voucher_code' => ['nullable', 'string', 'max:50', new InvalidVoucher($this->route('slug'), $this->getSessionIds())],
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
            'voucher_code' => 'Voucher Code',
        ];
    }

    /**
     * Fetch session IDs for participants in the current transaction.
     */
    protected function getSessionIds(): array
    {
        $eventTransactionUuid = EventTransaction::where('uuid', $this->route('uuid'))->first();
        $participants = Participant::where('event_transaction_id', $eventTransactionUuid->id)->pluck('session_id')->toArray();

        return $participants ?: [];
    }
}
