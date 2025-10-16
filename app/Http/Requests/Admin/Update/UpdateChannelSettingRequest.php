<?php

namespace App\Http\Requests\Admin\Update;

use App\Models\ChannelSetting;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateChannelSettingRequest extends FormRequest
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
        $channelSetting = ChannelSetting::where('uuid', $uuid)->first();

        return [
            'payment_type' => ['required', 'string', 'in:credit_card,bank_transfer,qr,e_wallet'],
            'name' => ['required', 'string', 'max:255', Rule::unique('channel_settings', 'name')->where(fn($query) => $query->where('payment_type', $this->payment_type))->ignore($channelSetting->id ?? null)],
            'value_type' => ['required', 'string', 'in:nominal,percent'],
            'real_value' => ['required', 'numeric', 'min:0'],
            'value' => ['required', 'numeric', 'min:0'],
            'payment_config' => ['required', 'json'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,heic', 'max:2048'],
        ];
    }
}
