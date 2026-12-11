<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public const INACTIVE = 0;

    public const ACTIVE = 1;

    public const GRADUATED = 2;

    public const STATUSES = [self::INACTIVE, self::ACTIVE, self::GRADUATED];

    // La tabla no tiene created_at/updated_at: Universidad A tampoco los maneja.
    public $timestamps = false;

    protected $fillable = [
        'student_code', 'identity_number', 'first_name', 'last_name',
        'program', 'academic_level', 'gpa', 'academic_status',
    ];

    // El id solo existe para Eloquent/MySQL; el identificador público es student_code.
    protected $hidden = ['id'];

    protected function casts(): array
    {
        return [
            'academic_level' => 'integer',
            'gpa' => 'float',
            'academic_status' => 'integer',
        ];
    }
}
