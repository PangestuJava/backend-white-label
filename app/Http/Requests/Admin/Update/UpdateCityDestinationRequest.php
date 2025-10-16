<?php

namespace App\Http\Requests\Admin\Update;

use App\Models\CityDestination;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCityDestinationRequest extends FormRequest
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
        $uuid = $this->route('uuid');
        $cityDestination = CityDestination::where('uuid', $uuid)->first();

        return [
            'country' => 'required',
            'name' => 'required|' . Rule::unique('city_destinations', 'name')->ignore($cityDestination->id ?? null),
            'hexa' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable',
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
            'country' => 'Country Name',
            'name' => 'City Destination Name',
            'hexa' => 'Hexa',
            'description' => 'Description',
            'image' => 'Image',
        ];
    }
}
