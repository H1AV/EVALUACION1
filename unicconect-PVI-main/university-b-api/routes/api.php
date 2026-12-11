<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Equivalente a AppController de Universidad A.
Route::get('/', fn () => 'Hello World!');

// Las rutas estáticas van antes que /{studentCode} para que no las capture.
Route::prefix('students')->controller(StudentController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::get('/active', 'active');
    Route::get('/graduated', 'graduates');
    Route::get('/statistics', 'statistics');
    Route::get('/identity/{identityNumber}', 'showByIdentityNumber');
    Route::get('/validate/{studentCode}', 'validateEnrollment');
    Route::get('/graduated/{studentCode}', 'showGraduated');
    Route::get('/level/{academicLevel}', 'byAcademicLevel');
    Route::get('/program/{program}', 'byProgram');
    Route::get('/gpa/{minimum}', 'byMinimumGpa');
    Route::get('/{studentCode}', 'show');
    Route::patch('/{studentCode}', 'update');
    Route::delete('/{studentCode}', 'destroy');
});
