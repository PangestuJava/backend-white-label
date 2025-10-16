<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBuyTicketRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fullName' => ['required'],
            'class_id' => ['required'],
            'session_id' => ['required'],
        ];
    }

    public function attributes(): array
    {
        return [
            'fullName' => 'fUll name',
            'class_id' => 'class name',
            'session_id' => 'session name',
        ];
    }
}
