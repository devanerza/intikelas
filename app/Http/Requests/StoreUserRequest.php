<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'identity_number' => ['nullable', 'string', 'max:255', 'unique:users,identity_number'],
            'semester' => [Rule::requiredIf($this->input('role') === 'mahasiswa'), 'nullable', 'integer', 'min:1', 'max:14'],
            'role' => ['required', Rule::in(['dosen', 'mahasiswa'])],
        ];
    }
}
