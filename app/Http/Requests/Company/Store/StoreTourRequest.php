<?php

namespace App\Http\Requests\Company\Store;

use Illuminate\Foundation\Http\FormRequest;

class StoreTourRequest extends FormRequest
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
            'merchant' => 'required|string|max:255',
            'client_key' => 'required|string',
            'server_key' => 'required|string',
            'name' => 'required|string|max:255',
            'contact' => 'required|numeric|digits_between:10,12',
            'country' => 'required|string',
            'city' => 'required|string',
            'tour_types' => 'required|array',
            'tour_types.*' => 'integer|exists:tour_types,id',
            'images' => 'required|array|min:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'users' => 'nullable|array',
            'users.*' => 'integer|exists:users,id',
            'description' => 'required|string',

            'active_period' => 'required|integer',
            'booking_minimum' => 'required|integer',
            'day_duration' => 'required|integer',
            'hour_duration' => 'required|integer',
            'tax'   => 'required|integer',
            'url_maps' => 'required|string',
            'detail_meeting_point' => 'required|string',
            'is_identity' => 'required|boolean',
            'is_birth_date' => 'required|boolean',
            'is_gender' => 'required|boolean',
            'available_days' => 'required|array',
            'available_days.*' => 'string',

            'rundowns' => 'required|array',
            'rundowns.*.days' => 'required|numeric|digits_between:1,12',
            'rundowns.*.name' => 'required|string|max:255',
            'rundowns.*.time' => 'required|date_format:H:i',
            'rundowns.*.due_time' => 'required|date_format:H:i|after:rundowns.*.time',
            'rundowns.*.description' => 'required|string',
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
            'rundowns' => 'rundowns',
            'rundowns.*.days' => 'days',
            'rundowns.*.name' => 'name',
            'rundowns.*.time' => 'time',
            'rundowns.*.due_time' => 'due time',
            'rundowns.*.description' => 'description',
            'brand_id' => 'brand',
            'contact' => 'contact number',
            'tour_types' => 'tour type',
            'images' => 'image',
            'users' => 'users',
            'active_period' => 'active period',
            'booking_minimum' => 'booking minimum',
            'day_duration' => 'day duration',
            'hour_duration' => 'hour duration',
            'tax' => 'tax',
            'url_maps' => 'URL maps',
            'detail_meeting_point' => 'meeting point details',
            'is_identity' => 'identity',
            'is_birth_date' => 'birth date',
            'is_gender' => 'gender',
            'available_days' => 'available days',
            'merchant' => 'merchant ID',
            'client_key' => 'client key',
            'server_key' => 'server key',
        ];
    }
}
