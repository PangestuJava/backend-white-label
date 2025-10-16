<?php

namespace App\Http\Requests\Admin\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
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
            'brand_id' => 'required',
            'user_id' => 'required',
            'business_type_id' => 'required',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'pic' => 'required|string|max:255',
            'pic_contact' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'postal_code' => 'required|string|max:255',
            'image.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'url_website' => 'nullable|string|max:255',
            'url_maps' => 'required|string|max:255',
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
            'brand_id' => 'brand',
            'user_id' => 'user',
            'business_type_id' => 'business type',
            'name' => 'name unit',
            'pic' => 'PIC name',
            'pic_country_code' => 'country code',
            'pic_contact' => 'PIC contact',
            'postal_code' => 'postal code',
            'url_website' => 'url website',
            'url_maps' => 'url maps',
            'image.*' => 'image'
        ];
    }
}
