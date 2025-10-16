<?php

namespace App\Http\Requests\Company\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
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
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'terms' => 'nullable|string',
            'contact' => 'required|numeric|digits_between:10,13',
            'name_maps' => 'required|string|max:255',
            'url_maps' => 'required|string',
            'tax' => 'nullable|numeric|min:0|max:100',
            'time' => 'required|date_format:H:i',
            'due_time' => 'required|date_format:H:i|after:time',
            'date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:date',
            'country' => 'required|string',
            'city' => 'required|string',
            'is_domicile' => 'required|boolean',
            'is_mdr_customer' => 'required|boolean',
            'users' => 'nullable|array',
            'users.*' => 'integer|exists:users,id',
            'image' => 'nullable|array',
            'image.*' => 'image|mimes:jpeg,png,jpg,webp,heic|max:2048',
            'image_trash' => 'nullable|array',
            'image_trash.*' => 'string|exists:media_events,uuid'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'brand_id' => 'Brand',
            'name' => 'Event Name',
            'description' => 'Description',
            'terms' => 'Terms & Conditions',
            'contact' => 'Contact',
            'name_maps' => 'Name Maps',
            'url_maps' => 'URL Maps',
            'time' => 'Event Time',
            'due_time' => 'Due Time',
            'date' => 'Event Date',
            'due_date' => 'Due Date',
            'image' => 'Images',
            'is_domicile' => 'Domicile',
            'is_mdr_customer' => 'MDR Customer',
        ];
    }
}
