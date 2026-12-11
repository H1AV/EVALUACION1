<?php

namespace App\DTOs\Students;

// Como en Universidad A, el código estudiantil y el documento no se pueden modificar.
final readonly class UpdateStudentDto
{
    public function __construct(
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $program = null,
        public ?int $academic_level = null,
        public ?float $gpa = null,
        public ?int $academic_status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(...$data);
    }

    // Solo los campos enviados en la solicitud.
    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($value) => $value !== null);
    }
}
