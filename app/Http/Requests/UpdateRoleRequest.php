<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         $roleId = $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[a-zA-Z0-9_-]+$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($roleId),
                Rule::notIn([
                    'admin',
                    'manager',
                    'member',
                    'viewer',
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Role name is required.',
            'name.string' => 'Role name must be a string.',
            'name.min' => 'Role name must be at least 3 characters.',
            'name.max' => 'Role name cannot exceed 100 characters.',
            'name.regex' => 'Role name may only contain letters, numbers, underscores and hyphens.',
            'name.unique' => 'This role name already exists.',
            'name.not_in' => 'This is a reserved system role.',
        ];
    }
}
