<?php

namespace App\Repositories;

use App\DTOs\Students\CreateStudentDto;
use App\DTOs\Students\UpdateStudentDto;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentStudentRepository implements StudentRepositoryInterface
{
    public function findAll(): Collection
    {
        return Student::all();
    }

    public function findByStudentCode(string $studentCode): ?Student
    {
        return Student::firstWhere('student_code', $studentCode);
    }

    public function findByIdentityNumber(string $identityNumber): ?Student
    {
        return Student::firstWhere('identity_number', $identityNumber);
    }

    public function findActive(): Collection
    {
        return Student::where('academic_status', Student::ACTIVE)->get();
    }

    public function validateEnrollment(string $studentCode): bool
    {
        return Student::where('student_code', $studentCode)
            ->where('academic_status', Student::ACTIVE)
            ->exists();
    }

    public function findGraduatedByStudentCode(string $studentCode): ?Student
    {
        return Student::where('student_code', $studentCode)
            ->where('academic_status', Student::GRADUATED)
            ->first();
    }

    public function findByAcademicLevel(int $academicLevel): Collection
    {
        return Student::where('academic_level', $academicLevel)->get();
    }

    public function findByProgram(string $program): Collection
    {
        return Student::where('program', $program)->get();
    }

    public function findGraduates(): Collection
    {
        return Student::where('academic_status', Student::GRADUATED)->get();
    }

    public function findByMinimumGpa(float $gpa): Collection
    {
        return Student::where('gpa', '>=', $gpa)->get();
    }

    public function getAcademicStatistics(): array
    {
        $average = Student::avg('gpa');

        return [
            'total_students' => Student::count(),
            'active_students' => Student::where('academic_status', Student::ACTIVE)->count(),
            'inactive_students' => Student::where('academic_status', Student::INACTIVE)->count(),
            'graduated_students' => Student::where('academic_status', Student::GRADUATED)->count(),
            'average_gpa' => $average === null ? null : (float) $average,
        ];
    }

    public function create(CreateStudentDto $dto): Student
    {
        return Student::create($dto->toArray());
    }

    public function update(string $studentCode, UpdateStudentDto $dto): ?Student
    {
        $student = $this->findByStudentCode($studentCode);
        $student?->update($dto->toArray());

        return $student;
    }

    public function delete(string $studentCode): bool
    {
        return (bool) $this->findByStudentCode($studentCode)?->delete();
    }
}
