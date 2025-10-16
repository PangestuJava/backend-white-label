<?php

namespace App\Http\Requests\Admin\Update;

use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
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
        $name = $this->route('name');
        $role = Role::where('name', $name)->first();

        return [
            'name' => 'required|string|max:255|' . Rule::unique('roles', 'name')->ignore($role->id ?? null),
            'permissions' => 'array',
            'permissions.*' => 'string|max:255',
        ];
    }
}
