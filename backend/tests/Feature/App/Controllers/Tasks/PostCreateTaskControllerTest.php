<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PostCreateTaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker; // Para generar UUIDs

    private User $user;

    private array $taskData;

    protected function setUp(): void
    {
        parent::setUp();

        // Arrange: Creamos un usuario que hará las peticiones
        $this->user = User::factory()->create();

        // Arrange: Preparamos datos válidos para una tarea
        $this->taskData = [
            'id' => $this->faker->uuid(),
            'title' => 'Mi primera tarea',
            'content' => 'Descripción de la tarea.',
            'is_completed' => false,
        ];
    }

    public function test_it_creates_a_task_successfully_with_valid_data(): void
    {
        // Act: Un usuario autenticado envía datos válidos para crear una tarea
        $response = $this->actingAs($this->user)->postJson(
            route('tasks.create'),
            $this->taskData
        );

        // Assert: Verificamos que la respuesta sea 201 Created
        $response->assertStatus(201);

        // Assert: Verificamos que la tarea existe en la base de datos con los datos correctos
        $this->assertDatabaseHas('tasks', [
            'id' => $this->taskData['id'],
            'title' => $this->taskData['title'],
            'user_id' => $this->user->id,
        ]);
    }

    public function test_it_returns_a_validation_error_for_invalid_data(): void
    {
        // Arrange: Modificamos los datos para que sean inválidos (título vacío)
        $invalidData = $this->taskData;
        $invalidData['title'] = '';

        // Act: El usuario envía los datos inválidos
        $response = $this->actingAs($this->user)->postJson(
            route('tasks.create'),
            $invalidData
        );

        // Assert: Verificamos que la respuesta sea 422 Unprocessable Entity
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');

        // Assert: Nos aseguramos de que no se creó ninguna tarea
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Act: Un usuario no autenticado (invitado) intenta crear una tarea
        $response = $this->postJson(route('tasks.create'), $this->taskData);

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
