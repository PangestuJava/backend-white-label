<?php

namespace App\Http\Requests\Company\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'pic_contact' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,heic,heif|max:2048',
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
            'pic_contact' => 'PIC Contact',
            'image' => 'Logo',
        ];
    }
}
