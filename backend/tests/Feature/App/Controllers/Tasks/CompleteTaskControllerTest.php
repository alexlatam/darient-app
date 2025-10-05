<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CompleteTaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private User $user;

    private Task $task;

    protected function setUp(): void
    {
        parent::setUp();
        // Arrange: Creamos un usuario y una tarea que le pertenece
        $this->user = User::factory()->create();
        $this->task = Task::factory()->create([
            'user_id' => $this->user->id,
            'is_completed' => false, // Nos aseguramos que no esté completada
        ]);
    }

    public function test_it_completes_a_task_successfully_for_the_owner(): void
    {
        // Act: El dueño de la tarea intenta completarla
        $response = $this->actingAs($this->user)
            ->patchJson(route('tasks.complete', ['task_id' => $this->task->id]));

        // Assert: Verificamos que la respuesta sea la esperada
        $response->assertStatus(202);

        // Assert: Verificamos que la tarea fue marcada como completada en la BD
        $this->assertNotFalse($this->task->fresh()->is_completed);
    }

    public function test_it_returns_a_forbidden_error_when_user_is_not_the_owner(): void
    {
        // Arrange: Creamos un segundo usuario que no es el dueño
        $notTheOwner = User::factory()->create();

        // Act: El usuario no autorizado intenta completar la tarea
        $response = $this->actingAs($notTheOwner)
            ->patchJson(route('tasks.complete', ['task_id' => $this->task->id]));

        // Assert: Verificamos la respuesta de acceso prohibido
        $response->assertStatus(403);
        $response->assertJson(['error' => 'You are not the owner of this task.']);

        // Assert: Nos aseguramos que la tarea no fue modificada en la BD
        $this->assertFalse((bool) $this->task->fresh()->is_completed);
    }

    public function test_it_returns_a_not_found_error_for_a_non_existent_task(): void
    {
        // Arrange: Un ID de tarea que no existe
        $nonExistentTaskId = $this->faker->uuid();

        // Act: El usuario intenta completar una tarea que no existe
        $response = $this->actingAs($this->user)
            ->patchJson(route('tasks.complete', ['task_id' => $nonExistentTaskId]));

        // Assert: Laravel automáticamente devuelve un 404
        $response->assertStatus(404);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Act: Un usuario no autenticado (invitado) intenta acceder al endpoint
        $response = $this->patchJson(route('tasks.complete', ['task_id' => $this->task->id]));

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
