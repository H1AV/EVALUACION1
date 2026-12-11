<?php

namespace App\Http\Requests;

use Illuminate\Support\Arr;

class UpdateStudentRequest extends ApiFormRequest
{
    // Mismas reglas de creación, opcionales y sin los identificadores.
    public function rules(): array
    {
        $rules = Arr::except((new CreateStudentRequest)->rules(), ['student_code', 'identity_number']);

        return array_map(fn (array $rule) => ['sometimes', ...$rule], $rules);
    }
}
