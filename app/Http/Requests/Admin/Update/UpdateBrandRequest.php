<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBrandRequest extends FormRequest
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
            'business_type_id' => 'required|exists:business_types,id',
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'address' => 'required|string',
            'pic' => 'required|string|max:255',
            'pic_country_code' => 'required|string|max:2',
            'pic_contact' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,heic,heif|max:2048',
        ];
    }

    public function attributes(): array
    {
        return [
            'business_type_id' => 'Business Type',
            'name' => 'Name',
            'country' => 'Country',
            'province' => 'Province',
            'city' => 'City',
            'postal_code' => 'Postal Code',
            'address' => 'Address',
            'pic' => 'PIC',
            'pic_country_code' => 'Country',
            'pic_contact' => 'PIC Contact',
            'image' => 'Logo',
        ];
    }
}
