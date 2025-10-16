<?php

namespace App\Http\Requests\Admin\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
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
            'company_email' => 'required|string|email|lowercase|max:255|unique:users,email|different:owner_email',
            'company_country_code' => 'required|string|max:2',
            'company_phone_number' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'bank_account_name' => 'required|string|max:255',
            'bank_account_number' => 'required|numeric|digits_between:10,20',
            'owner_name' => 'required|string|max:255',
            'owner_country_code' => 'required|string|max:2',
            'owner_phone_number' => 'required|string|max:20',
            'owner_email' => 'required|string|email|lowercase|max:255|different:company_email',
            'pic' => 'required|string|max:255',
            'pic_country_code' => 'required|string|max:2',
            'pic_contact' => 'required|string|max:20',
            'address' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,heic,heif|max:2048',
            'nib' => 'required|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'business_license' => 'required|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'npwp' => 'required|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'deed_of_establishment' => 'required|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'bank_book' => 'required|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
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
            'company_email' => 'company email',
            'company_country_code' => 'country',
            'company_phone_number' => 'company phone number',
            'country' => 'country',
            'province' => 'province',
            'city' => 'city',
            'bank_name' => 'bank name',
            'bank_account_name' => 'bank account name',
            'bank_account_number' => 'bank account number',
            'owner_name' => 'owner name',
            'owner_country_code' => 'country',
            'owner_phone_number' => 'owner phone number',
            'owner_email' => 'owner email',
            'pic' => 'person in charge name',
            'pic_country_code' => 'country',
            'pic_contact' => 'person in charge contact',
            'address' => 'address',
            'image' => 'company image',
            'nib' => 'business identification number',
            'business_license' => 'business license',
            'npwp' => 'tax identification number',
            'deed_of_establishment' => 'deed of establishment',
            'bank_book' => 'bank book',
            'is_fee_by_ticket' => 'fee by ticket',
        ];
    }
}
