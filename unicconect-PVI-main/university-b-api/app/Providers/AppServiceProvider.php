<?php

namespace App\Providers;

use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\EloquentStudentRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Único punto para cambiar de implementación: usar MemoryStudentRepository::class.
        $this->app->bind(StudentRepositoryInterface::class, EloquentStudentRepository::class);
    }
}
