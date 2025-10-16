<?php

namespace App\Http\Requests\Admin\Update;

use App\Models\TopicReference;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTopicReferenceRequest extends FormRequest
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
        $topicReference = TopicReference::where('uuid', $uuid)->first();

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('topic_references', 'name')->ignore($topicReference ? $topicReference->id : null),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Name Topic Reference',
        ];
    }
}
