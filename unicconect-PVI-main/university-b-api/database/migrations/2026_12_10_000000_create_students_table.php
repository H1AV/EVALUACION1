<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            // Distingue mayúsculas y acentos en las búsquedas, como PostgreSQL en Universidad A.
            $table->collation('utf8mb4_0900_as_cs');

            $table->id();
            $table->string('student_code', 30)->unique();
            $table->string('identity_number', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('program', 150);
            $table->unsignedTinyInteger('academic_level');
            $table->decimal('gpa', 4, 2);
            $table->unsignedTinyInteger('academic_status')->default(1);
        });

        // Blueprint no genera CHECK; SQLite (pruebas) no admite agregarlos con ALTER TABLE.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE students
                ADD CONSTRAINT students_gpa_check CHECK (gpa BETWEEN 0 AND 20),
                ADD CONSTRAINT students_level_check CHECK (academic_level BETWEEN 1 AND 12),
                ADD CONSTRAINT students_status_check CHECK (academic_status IN (0, 1, 2))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
