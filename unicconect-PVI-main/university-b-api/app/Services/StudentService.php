<?php

namespace App\Services;

use App\DTOs\Students\CreateStudentDto;
use App\DTOs\Students\UpdateStudentDto;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class StudentService
{
    public function __construct(private readonly StudentRepositoryInterface $repository) {}

    public function findAll(): Collection
    {
        return $this->repository->findAll();
    }

    public function findByStudentCode(string $studentCode): Student
    {
        return $this->repository->findByStudentCode($studentCode)
            ?? $this->notFound($studentCode);
    }

    // Igual que en Universidad A: si no existe, no es un error.
    public function findByIdentityNumber(string $identityNumber): ?Student
    {
        return $this->repository->findByIdentityNumber($identityNumber);
    }

    public function findActive(): Collection
    {
        return $this->repository->findActive();
    }

    public function validateEnrollment(string $studentCode): array
    {
        $student = $this->repository->findByStudentCode($studentCode)
            ?? throw new NotFoundHttpException('Student code does not exist');

        return [
            'student_code' => $student->student_code,
            'academic_status' => $student->academic_status,
            'valid' => $student->academic_status === Student::ACTIVE,
        ];
    }

    public function findByAcademicLevel(int $academicLevel): Collection
    {
        return $this->repository->findByAcademicLevel($academicLevel);
    }

    public function findByProgram(string $program): Collection
    {
        return $this->repository->findByProgram($program);
    }

    public function findGraduatedByStudentCode(string $studentCode): Student
    {
        $student = $this->findByStudentCode($studentCode);

        if ($student->academic_status !== Student::GRADUATED) {
            throw new NotFoundHttpException("Student with code $studentCode is not a graduate");
        }

        return $student;
    }

    public function findGraduates(): Collection
    {
        return $this->repository->findGraduates();
    }

    public function findByMinimumGpa(float $gpa): Collection
    {
        return $this->repository->findByMinimumGpa($gpa);
    }

    public function getAcademicStatistics(): array
    {
        return $this->repository->getAcademicStatistics();
    }

    public function create(CreateStudentDto $dto): Student
    {
        return $this->repository->create($dto);
    }

    public function update(string $studentCode, UpdateStudentDto $dto): Student
    {
        return $this->repository->update($studentCode, $dto) ?? $this->notFound($studentCode);
    }

    public function delete(string $studentCode): void
    {
        if (! $this->repository->delete($studentCode)) {
            $this->notFound($studentCode);
        }
    }

    private function notFound(string $studentCode): never
    {
        throw new NotFoundHttpException("Student with code $studentCode not found");
    }
}
