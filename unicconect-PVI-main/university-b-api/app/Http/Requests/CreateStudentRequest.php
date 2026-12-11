<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Validation\Rule;

class CreateStudentRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'student_code' => ['required', 'string', 'max:30', 'unique:students'],
            'identity_number' => ['required', 'string', 'max:30', 'unique:students'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'program' => ['required', 'string', 'max:150'],
            'academic_level' => ['required', 'integer:strict', 'between:1,12'],
            'gpa' => ['required', 'numeric:strict', 'decimal:0,2', 'between:0,20'],
            'academic_status' => ['required', 'integer:strict', Rule::in(Student::STATUSES)],
        ];
    }
}
