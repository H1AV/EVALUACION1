<?php

namespace App\Repositories\Contracts;

use App\DTOs\Students\CreateStudentDto;
use App\DTOs\Students\UpdateStudentDto;
use App\Models\Student;
use Illuminate\Support\Collection;

// En Universidad B el student_code cumple el papel del id y de la matrícula de Universidad A.
interface StudentRepositoryInterface
{
    public function findAll(): Collection;

    public function findByStudentCode(string $studentCode): ?Student;

    public function findByIdentityNumber(string $identityNumber): ?Student;

    public function findActive(): Collection;

    public function validateEnrollment(string $studentCode): bool;

    public function findGraduatedByStudentCode(string $studentCode): ?Student;

    public function findByAcademicLevel(int $academicLevel): Collection;

    public function findByProgram(string $program): Collection;

    public function findGraduates(): Collection;

    public function findByMinimumGpa(float $gpa): Collection;

    /** @return array{total_students:int, active_students:int, inactive_students:int, graduated_students:int, average_gpa:?float} */
    public function getAcademicStatistics(): array;

    public function create(CreateStudentDto $dto): Student;

    public function update(string $studentCode, UpdateStudentDto $dto): ?Student;

    public function delete(string $studentCode): bool;
}
