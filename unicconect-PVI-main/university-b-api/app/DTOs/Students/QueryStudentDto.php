<?php

namespace App\DTOs\Students;

// Equivalente a QueryStudentDto de Universidad A: definido, pero ningún endpoint lo usa todavía.
final readonly class QueryStudentDto
{
    public function __construct(
        public ?string $student_code = null,
        public ?string $identity_number = null,
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $program = null,
        public ?int $academic_status = null,
        public ?float $minimum_gpa = null,
        public ?float $maximum_gpa = null,
    ) {}
}
