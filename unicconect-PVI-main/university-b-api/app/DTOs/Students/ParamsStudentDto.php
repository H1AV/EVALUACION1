<?php

namespace App\DTOs\Students;

// Equivalente a ParamsStudentDto de Universidad A: definido, pero ningún endpoint lo usa todavía.
final readonly class ParamsStudentDto
{
    public function __construct(public string $student_code) {}
}
