<?php

namespace App\Http\Controllers;

use App\DTOs\Students\CreateStudentDto;
use App\DTOs\Students\UpdateStudentDto;
use App\Http\Requests\CreateStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class StudentController extends Controller
{
    public function __construct(private readonly StudentService $studentService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->studentService->findAll());
    }

    public function show(string $studentCode): JsonResponse
    {
        return response()->json($this->studentService->findByStudentCode($studentCode));
    }

    public function showByIdentityNumber(string $identityNumber): JsonResponse|Response
    {
        $student = $this->studentService->findByIdentityNumber($identityNumber);

        // Universidad A responde 200 con cuerpo vacío cuando no hay coincidencia.
        return $student ? response()->json($student) : response('', 200);
    }

    public function active(): JsonResponse
    {
        return response()->json($this->studentService->findActive());
    }

    public function validateEnrollment(string $studentCode): JsonResponse
    {
        return response()->json($this->studentService->validateEnrollment($studentCode));
    }

    public function showGraduated(string $studentCode): JsonResponse
    {
        return response()->json($this->studentService->findGraduatedByStudentCode($studentCode));
    }

    public function byAcademicLevel(string $academicLevel): JsonResponse
    {
        // Equivalente a ParseIntPipe.
        abort_unless((bool) preg_match('/^-?\d+$/', $academicLevel), 400, 'Validation failed (numeric string is expected)');

        return response()->json($this->studentService->findByAcademicLevel((int) $academicLevel));
    }

    public function byProgram(string $program): JsonResponse
    {
        return response()->json($this->studentService->findByProgram($program));
    }

    public function graduates(): JsonResponse
    {
        return response()->json($this->studentService->findGraduates());
    }

    public function byMinimumGpa(string $minimum): JsonResponse
    {
        // Equivalente a ParseFloatPipe.
        abort_unless(is_numeric($minimum), 400, 'Validation failed (numeric string is expected)');

        return response()->json($this->studentService->findByMinimumGpa((float) $minimum));
    }

    public function statistics(): JsonResponse
    {
        return response()->json($this->studentService->getAcademicStatistics());
    }

    public function store(CreateStudentRequest $request): JsonResponse
    {
        $student = $this->studentService->create(CreateStudentDto::fromArray($request->validated()));

        return response()->json($student, 201);
    }

    public function update(UpdateStudentRequest $request, string $studentCode): JsonResponse
    {
        $student = $this->studentService->update($studentCode, UpdateStudentDto::fromArray($request->validated()));

        return response()->json($student);
    }

    public function destroy(string $studentCode): Response
    {
        $this->studentService->delete($studentCode);

        return response()->noContent();
    }
}
