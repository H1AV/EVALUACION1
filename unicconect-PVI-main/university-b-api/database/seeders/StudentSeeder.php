<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    // Se puede ejecutar varias veces: no duplica ni sobrescribe registros existentes.
    public function run(): void
    {
        foreach (require app_path('Data/students.php') as $student) {
            Student::firstOrCreate(['student_code' => $student['student_code']], $student);
        }
    }
}
