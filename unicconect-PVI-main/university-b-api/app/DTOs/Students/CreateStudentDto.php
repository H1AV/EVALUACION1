<?php

namespace App\DTOs\Students;

final readonly class CreateStudentDto
{
    public function __construct(
        public string $student_code,
        public string $identity_number,
        public string $first_name,
        public string $last_name,
        public string $program,
        public int $academic_level,
        public float $gpa,
        public int $academic_status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(...$data);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
