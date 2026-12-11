<?php

namespace App\Repositories;

use App\DTOs\Students\CreateStudentDto;
use App\DTOs\Students\UpdateStudentDto;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Support\Collection;

// Alternativa en memoria: usa Student solo como objeto de datos, nunca consulta la base.
// shortcut: PHP reinicia la memoria en cada solicitud, así que los cambios no persisten
// entre peticiones (en NestJS sí, mientras el proceso vive); usar caché si hiciera falta.
class MemoryStudentRepository implements StudentRepositoryInterface
{
    private Collection $students;

    public function __construct()
    {
        $this->students = collect(require app_path('Data/students.php'))
            ->map(fn (array $data, int $index) => (new Student)->forceFill(['id' => $index + 1, ...$data]));
    }

    public function findAll(): Collection
    {
        return $this->students->values();
    }

    public function findByStudentCode(string $studentCode): ?Student
    {
        return $this->students->first(fn (Student $s) => $s->student_code === $studentCode);
    }

    public function findByIdentityNumber(string $identityNumber): ?Student
    {
        return $this->students->first(fn (Student $s) => $s->identity_number === $identityNumber);
    }

    public function findActive(): Collection
    {
        return $this->filter(fn (Student $s) => $s->academic_status === Student::ACTIVE);
    }

    public function validateEnrollment(string $studentCode): bool
    {
        return $this->findByStudentCode($studentCode)?->academic_status === Student::ACTIVE;
    }

    public function findGraduatedByStudentCode(string $studentCode): ?Student
    {
        $student = $this->findByStudentCode($studentCode);

        return $student?->academic_status === Student::GRADUATED ? $student : null;
    }

    public function findByAcademicLevel(int $academicLevel): Collection
    {
        return $this->filter(fn (Student $s) => $s->academic_level === $academicLevel);
    }

    public function findByProgram(string $program): Collection
    {
        return $this->filter(fn (Student $s) => $s->program === $program);
    }

    public function findGraduates(): Collection
    {
        return $this->filter(fn (Student $s) => $s->academic_status === Student::GRADUATED);
    }

    public function findByMinimumGpa(float $gpa): Collection
    {
        return $this->filter(fn (Student $s) => $s->gpa >= $gpa);
    }

    public function getAcademicStatistics(): array
    {
        return [
            'total_students' => $this->students->count(),
            'active_students' => $this->findActive()->count(),
            'inactive_students' => $this->filter(fn (Student $s) => $s->academic_status === Student::INACTIVE)->count(),
            'graduated_students' => $this->findGraduates()->count(),
            'average_gpa' => $this->students->avg('gpa'),
        ];
    }

    public function create(CreateStudentDto $dto): Student
    {
        $student = (new Student)->forceFill(['id' => $this->students->max('id') + 1, ...$dto->toArray()]);
        $this->students->push($student);

        return $student;
    }

    public function update(string $studentCode, UpdateStudentDto $dto): ?Student
    {
        return $this->findByStudentCode($studentCode)?->fill($dto->toArray());
    }

    public function delete(string $studentCode): bool
    {
        $before = $this->students->count();
        $this->students = $this->students->reject(fn (Student $s) => $s->student_code === $studentCode);

        return $this->students->count() < $before;
    }

    private function filter(callable $condition): Collection
    {
        return $this->students->filter($condition)->values();
    }
}
