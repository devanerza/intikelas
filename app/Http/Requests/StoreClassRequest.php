<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'academic_period_id' => ['required', 'exists:academic_periods,id'],
            'lecturer_id' => ['required', 'exists:users,id'],
            'name' => ['required', 'string', 'max:50'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ];
    }
}
