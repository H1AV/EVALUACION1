<?php

namespace Tests\Feature;

use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\EloquentStudentRepository;
use App\Repositories\MemoryStudentRepository;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

// Corre sobre SQLite en memoria (phpunit.xml): nunca toca la base MySQL.
class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_STUDENT = [
        'student_code' => 'UCB99', 'identity_number' => '999SC', 'first_name' => 'Eva', 'last_name' => 'Paz',
        'program' => 'Law', 'academic_level' => 1, 'gpa' => 15.5, 'academic_status' => 1,
    ];

    public static function repositories(): array
    {
        return [[EloquentStudentRepository::class], [MemoryStudentRepository::class]];
    }

    // singleton: el repositorio en memoria debe conservar los cambios entre peticiones de la prueba.
    private function useRepository(string $repository): void
    {
        $this->seed(StudentSeeder::class);
        $this->app->singleton(StudentRepositoryInterface::class, $repository);
    }

    #[DataProvider('repositories')]
    public function test_queries(string $repository): void
    {
        $this->useRepository($repository);

        $this->get('/api')->assertOk()->assertSee('Hello World!');
        $this->getJson('/api/students')->assertOk()->assertJsonCount(15)->assertJsonMissingPath('0.id');
        $this->getJson('/api/students/UCB10')->assertOk()->assertJsonPath('gpa', 17)->assertJsonMissingPath('id');
        $this->getJson('/api/students/identity/4545448SC')->assertOk()->assertJsonPath('student_code', 'UCB10');
        $this->assertSame('', $this->get('/api/students/identity/none')->assertOk()->getContent());
        $this->getJson('/api/students/active')->assertOk()->assertJsonCount(8);
        $this->getJson('/api/students/graduated')->assertOk()->assertJsonCount(4);
        $this->getJson('/api/students/graduated/UCB14')->assertOk();
        $this->getJson('/api/students/graduated/UCB10')->assertNotFound();
        $this->getJson('/api/students/validate/UCB10')->assertOk()->assertJsonPath('valid', true);
        $this->getJson('/api/students/validate/UCB12')->assertOk()->assertJsonPath('valid', false);
        $this->getJson('/api/students/validate/NOPE')->assertNotFound()->assertJsonPath('statusCode', 404);
        $this->getJson('/api/students/level/3')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/students/level/abc')->assertStatus(400);
        $this->getJson('/api/students/program/System%20Engineering')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/students/program/system%20engineering')->assertOk()->assertJsonCount(0);
        $this->getJson('/api/students/gpa/18')->assertOk()->assertJsonCount(5);
        $this->getJson('/api/students/gpa/abc')->assertStatus(400);
        $this->getJson('/api/students/statistics')->assertOk()->assertJson([
            'total_students' => 15, 'active_students' => 8, 'inactive_students' => 3, 'graduated_students' => 4,
        ]);
        $this->getJson('/api/students/NOPE')->assertNotFound()->assertJsonPath('error', 'Not Found');
    }

    #[DataProvider('repositories')]
    public function test_create_update_delete(string $repository): void
    {
        $this->useRepository($repository);

        $this->postJson('/api/students', self::NEW_STUDENT)->assertCreated()->assertExactJson(self::NEW_STUDENT);
        $this->patchJson('/api/students/UCB99', ['gpa' => 20, 'academic_status' => 0])
            ->assertOk()->assertJsonPath('gpa', 20)->assertJsonPath('academic_status', 0)->assertJsonPath('first_name', 'Eva');
        $this->deleteJson('/api/students/UCB99')->assertNoContent();
        $this->deleteJson('/api/students/UCB99')->assertNotFound();
        $this->patchJson('/api/students/UCB99', ['gpa' => 1])->assertNotFound();
    }

    public function test_validation(): void
    {
        $this->seed(StudentSeeder::class);

        $invalid = [
            ['student_code' => 'UCB10'], ['identity_number' => '4545448SC'], ['gpa' => 20.01], ['gpa' => -1],
            ['gpa' => '15'], ['gpa' => 15.555], ['academic_level' => 13], ['academic_status' => 3],
            ['first_name' => ''], ['email' => 'a@b.com'],
        ];

        foreach ($invalid as $override) {
            $this->postJson('/api/students', [...self::NEW_STUDENT, ...$override])
                ->assertStatus(400)->assertJsonPath('error', 'Bad Request');
        }

        $this->postJson('/api/students', [])->assertStatus(400);
        $this->patchJson('/api/students/UCB10', ['student_code' => 'X'])->assertStatus(400);
        $this->patchJson('/api/students/UCB10', ['gpa' => null])->assertStatus(400);
        $this->assertDatabaseCount('students', 15);
    }
}
