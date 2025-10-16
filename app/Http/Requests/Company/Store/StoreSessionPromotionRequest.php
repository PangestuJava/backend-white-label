<?php

namespace App\Http\Requests\Company\Store;

use App\Models\SessionPromotionView;
use Illuminate\Foundation\Http\FormRequest;

class StoreSessionPromotionRequest extends FormRequest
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
        $session = SessionPromotionView::where('session_id', $this->route('id'))->first();

        $rules = [
            'type' => 'required|in:percent,nominal',
            'quota' => 'required|integer|min:0',
            'date' => 'required|date|before_or_equal:due_date',
            'due_date' => 'required|date|after_or_equal:date',
        ];

        if ($this->input('type') === 'percent') {
            $rules['value'] = 'required|integer|min:0|max:100';
        } else {
            $rules['value'] = 'required|integer|min:0|max:' . $session->price;
        }

        return $rules;
    }
}
