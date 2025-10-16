<?php

namespace App\Http\Requests\Admin\Update;

use App\Models\Company;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:255',
            'postal_code' => 'required|numeric|digits_between:5,10',
            'fee_event_id' => 'required|exists:fees,id',
            'country' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'bank_account_name' => 'required|string|max:255',
            'bank_account_number' => 'required|numeric|digits_between:10,20',
            'pic' => 'required|string|max:255',
            'pic_country_code' => 'required|string|max:2',
            'pic_contact' => 'required|numeric|digits_between:10,12',
            'address' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,heic,heif|max:2048',
            'nib' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'business_license' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'npwp' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'deed_of_establishment' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'bank_book' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'contract' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'is_fee_by_ticket' => 'required|boolean',
        ];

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
            'name' => 'company name',
            'postal_code' => 'postal code',
            'fee_event_id' => 'fee event',
            'country' => 'country',
            'province' => 'province',
            'city' => 'city',
            'bank_name' => 'bank name',
            'bank_account_name' => 'bank account name',
            'bank_account_number' => 'bank account number',
            'pic' => 'person in charge name',
            'pic_country_code' => 'country code',
            'pic_contact' => 'person in charge contact',
            'address' => 'address',
            'image' => 'company image',
            'nib' => 'business identification number',
            'business_license' => 'business license',
            'npwp' => 'tax identification number',
            'deed_of_establishment' => 'deed of establishment',
            'bank_book' => 'bank book',
            'contract' => 'contract',
            'is_fee_by_ticket' => 'fee by ticket',
        ];
    }
}
