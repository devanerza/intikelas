<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $class = $this->route('class');

        return [
            'course_id' => ['required', 'exists:courses,id'],
            'academic_period_id' => ['required', 'exists:academic_periods,id'],
            'lecturer_id' => ['required', 'exists:users,id'],
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('course_classes', 'name')
                    ->where(fn ($query) => $query
                        ->where('course_id', $this->input('course_id'))
                        ->where('academic_period_id', $this->input('academic_period_id')))
                    ->ignore($class->id),
            ],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ];
    }
}
