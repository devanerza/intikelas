<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'identity_number' => ['nullable', 'string', 'max:255', Rule::unique('users', 'identity_number')->ignore($user->id)],
            'semester' => [Rule::requiredIf($this->input('role') === 'mahasiswa'), 'nullable', 'integer', 'min:1', 'max:14'],
            'role' => ['required', Rule::in(['dosen', 'mahasiswa'])],
        ];
    }
}
