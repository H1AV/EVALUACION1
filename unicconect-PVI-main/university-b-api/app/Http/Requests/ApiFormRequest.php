<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

// Equivalente al ValidationPipe global de main.ts (whitelist + forbidNonWhitelisted).
abstract class ApiFormRequest extends FormRequest
{
    public function after(): array
    {
        return [function (Validator $validator) {
            foreach (array_diff(array_keys($this->post()), array_keys($this->rules())) as $field) {
                $validator->errors()->add($field, "property $field should not exist");
            }
        }];
    }

    // NestJS responde 400 (no 422) ante errores de validación.
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => $validator->errors()->all(),
            'error' => 'Bad Request',
            'statusCode' => 400,
        ], 400));
    }
}
