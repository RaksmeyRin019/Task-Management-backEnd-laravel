<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddProjectMembersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'members' => ['required', 'array', 'min:1'],
            'members.*' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}