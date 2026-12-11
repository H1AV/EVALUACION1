# Universidad B API (UniConnect SCZ)

API REST en Laravel 13, Eloquent y MySQL 8.4. Es independiente de Universidad A, usa nomenclatura en inglés y calificaciones de 0 a 20.

## Requisitos

PHP 8.3 o superior (con `pdo_mysql` y `pdo_sqlite`), Composer y Docker Desktop.

## Instalación y ejecución

Desde la raíz del repositorio (el `.env` raíz define las contraseñas del contenedor):

```bash
docker compose up -d university-b-db
cd university-b-api
composer install
```

En un clon nuevo, crea el `.env` y escribe en `DB_PASSWORD` el valor de `UNIVERSITY_B_DB_PASSWORD`:

```bash
cp .env.example .env
php artisan key:generate
```

Después:

```bash
php artisan migrate
php artisan db:seed
php artisan serve      # http://localhost:3002/api
```

MySQL: `127.0.0.1:3307` (3306 dentro del contenedor), base `university_b-db`, usuario `university_b`.

El seeder inserta 15 estudiantes. Se puede repetir sin duplicar ni sobrescribir registros.

## Pruebas

```bash
php artisan test
```

Usan SQLite en memoria; no tocan MySQL.

## Endpoints

| Operación | Universidad A (`:3001`) | Universidad B (`:3002`) |
|---|---|---|
| Saludo | `GET /api` | `GET /api` |
| Listar | `GET /api/students` | `GET /api/students` |
| Por identificador | `GET /api/students/:id` | `GET /api/students/{student_code}` |
| Por documento | `GET /api/students/Documento/:documento` | `GET /api/students/identity/{identity_number}` |
| Activos | `GET /api/students/Active` | `GET /api/students/active` |
| Validar matrícula | `GET /api/students/validate/:matricula` | `GET /api/students/validate/{student_code}` |
| Graduado específico | `GET /api/students/Graduado/:id` | `GET /api/students/graduated/{student_code}` |
| Por semestre / nivel | `GET /api/students/Semestre/:semestre` | `GET /api/students/level/{academic_level}` |
| Por carrera | `GET /api/students/Carrera/:carrera` | `GET /api/students/program/{program}` |
| Graduados | `GET /api/students/Graduados` | `GET /api/students/graduated` |
| Promedio mínimo | `GET /api/students/Promedio/:minimo` | `GET /api/students/gpa/{minimum}` |
| Estadísticas | `GET /api/students/Estadisticas` | `GET /api/students/statistics` |
| Crear | `POST /api/students` (201) | `POST /api/students` (201) |
| Actualizar | `PATCH /api/students/:id` (200) | `PATCH /api/students/{student_code}` (200) |
| Eliminar | `DELETE /api/students/:id` (204) | `DELETE /api/students/{student_code}` (204) |

Errores: `400` validación, `404` no encontrado, con el formato `{message, error, statusCode}` de NestJS.

## Ejemplos para Postman

Cabeceras: `Content-Type: application/json` y `Accept: application/json`.

`POST http://localhost:3002/api/students`

```json
{
    "student_code": "UCB99",
    "identity_number": "999SC",
    "first_name": "Eva",
    "last_name": "Paz",
    "program": "Law",
    "academic_level": 1,
    "gpa": 15.5,
    "academic_status": 1
}
```

`PATCH http://localhost:3002/api/students/UCB99` (solo los campos a cambiar; `student_code` e `identity_number` no se pueden modificar)

```json
{ "gpa": 19.75, "academic_status": 2 }
```

`academic_status`: 0 = INACTIVE, 1 = ACTIVE, 2 = GRADUATED.

## Arquitectura

```
Request → Form Request → StudentController → StudentService → StudentRepositoryInterface
                                                                 ├─ EloquentStudentRepository → MySQL
                                                                 └─ MemoryStudentRepository
```

**Patrón Repository.** El servicio contiene las reglas de negocio y solo conoce la interfaz. Las consultas están en los repositorios. `Student` se usa en las demás capas únicamente como objeto de datos.

**Inyección de dependencias.** El controlador pide `StudentService` en su constructor y el servicio pide `StudentRepositoryInterface`. El Service Container resuelve ambos. La implementación se elige en una sola línea de `app/Providers/AppServiceProvider.php`:

```php
$this->app->bind(StudentRepositoryInterface::class, EloquentStudentRepository::class);
```

Al cambiarla por `MemoryStudentRepository::class`, los datos salen de `app/Data/students.php`. PHP reinicia la memoria en cada solicitud, así que en ese modo los cambios de `POST`, `PATCH` y `DELETE` no persisten.

**El `id` interno** es la clave primaria de MySQL/Eloquent. No aparece en el JSON; el identificador público es `student_code`.

## Equivalencias

| Universidad A | Universidad B |
|---|---|
| `main.ts` | `bootstrap/app.php`, `SERVER_PORT` en `.env` |
| `app.module.ts`, `students.module.ts` | `AppServiceProvider`, `config/database.php` |
| `students.controller.ts` | `StudentController`, `routes/api.php` |
| `students.service.ts` | `StudentService` |
| `student.repository.interface.ts` | `Repositories/Contracts/StudentRepositoryInterface` |
| Repositorios TypeORM y memoria | `EloquentStudentRepository`, `MemoryStudentRepository` |
| Entidad e interfaz `student` | `Models/Student` y migración |
| DTO y `ValidationPipe` | `DTOs/Students` y `Http/Requests` |
| `students.data.ts` | `Data/students.php` y `StudentSeeder` |

`QueryStudentDto` y `ParamsStudentDto` existen sin uso, igual que en Universidad A.

## Diferencias deliberadas respecto a Universidad A

- Las rutas están en inglés y en minúsculas. Laravel distingue mayúsculas en las rutas.
- `student_code` reemplaza al `id` y a la matrícula.
- Las estadísticas usan `snake_case` (`total_students`, `average_gpa`, ...).
- `gpa` admite como máximo 2 decimales.
