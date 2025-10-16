<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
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
            'pic' => 'required|string|max:255',
            'pic_contact' => 'required|string|max:20',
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
            'pic' => 'PIC name',
            'pic_contact' => 'PIC contact',
            'url_website' => 'url website',
            'url_maps' => 'url maps',
        ];
    }
}
