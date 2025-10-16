<?php

namespace App\Http\Requests\Company\Update;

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
        return [
            'name' => 'required|string|max:255',
            'postal_code' => 'required|numeric|digits_between:5,10',
            'country' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'bank_account_name' => 'required|string|max:255',
            'bank_account_number' => 'required|numeric|digits_between:10,20',
            'pic' => 'required|string|max:255',
            'pic_contact' => 'required|numeric|digits_between:10,12',
            'address' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,heic,heif|max:2048',
            'nib' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'business_license' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'npwp' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'deed_of_establishment' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
            'bank_book' => 'nullable|file|mimes:jpeg,png,jpg,webp,heic,heif,pdf|max:2048',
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
            'name' => 'company name',
            'postal_code' => 'postal code',
            'country' => 'country',
            'province' => 'province',
            'city' => 'city',
            'bank_name' => 'bank name',
            'bank_account_number' => 'bank account number',
            'pic' => 'person in charge name',
            'pic_contact' => 'person in charge contact',
            'address' => 'address',
            'image' => 'company image',
            'nib' => 'business identification number',
            'business_license' => 'business license',
            'npwp' => 'tax identification number',
            'deed_of_establishment' => 'deed of establishment',
            'bank_book' => 'bank book',
        ];
    }
}
