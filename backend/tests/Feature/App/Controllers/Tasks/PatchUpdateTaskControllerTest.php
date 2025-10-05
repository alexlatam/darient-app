<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PatchUpdateTaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_it_updates_a_task_successfully_for_the_owner(): void
    {
        // Arrange: Creamos un usuario y una tarea que le pertenece
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id, 'title' => 'Título Original']);
        $updateData = ['title' => 'Título Actualizado'];

        // Act: El dueño de la tarea intenta actualizarla con datos válidos
        $response = $this->actingAs($owner)
            ->patchJson(route('tasks.update', ['task_id' => $task->id]), $updateData);

        // Assert: Verificamos que la respuesta sea 204 No Content
        $response->assertStatus(204);

        // Assert: Verificamos que la tarea fue actualizada en la base de datos
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Título Actualizado',
        ]);
    }

    public function test_it_returns_a_forbidden_error_when_user_is_not_the_owner(): void
    {
        // Arrange: Creamos el dueño, la tarea, y otro usuario no autorizado
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id, 'title' => 'Título Original']);
        $notTheOwner = User::factory()->create();
        $updateData = ['title' => 'Título Malicioso'];

        // Act: El usuario no autorizado intenta actualizar la tarea
        $response = $this->actingAs($notTheOwner)
            ->patchJson(route('tasks.update', ['task_id' => $task->id]), $updateData);

        // Assert: Verificamos la respuesta de acceso prohibido (asumiendo un código 403)
        $response->assertStatus(403);

        // Assert: Nos aseguramos que la tarea NO fue actualizada en la BD
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Título Original',
        ]);
    }

    public function test_it_returns_a_validation_error_for_invalid_data(): void
    {
        // Arrange: Creamos un usuario, su tarea, y datos inválidos (título vacío)
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);
        $invalidData = ['title' => '']; // Asumiendo que el título es requerido

        // Act: El dueño intenta actualizar la tarea con datos inválidos
        $response = $this->actingAs($owner)
            ->patchJson(route('tasks.update', ['task_id' => $task->id]), $invalidData);

        // Assert: Verificamos la respuesta de validación 422
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    public function test_it_returns_a_not_found_error_for_a_non_existent_task(): void
    {
        // Arrange: Un usuario autenticado y un ID de tarea que no existe
        $user = User::factory()->create();
        $nonExistentTaskId = $this->faker->uuid();

        // Act: El usuario intenta actualizar una tarea que no existe
        $response = $this->actingAs($user)
            ->patchJson(route('tasks.update', ['task_id' => $nonExistentTaskId]), ['title' => 'Test']);

        // Assert: El FormRequest (FindTaskRequest) devuelve un 404
        $response->assertStatus(404);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Arrange: Creamos una tarea cualquiera
        $task = Task::factory()->create(['user_id' => User::factory()->create()->id]);

        // Act: Un usuario no autenticado (invitado) intenta actualizar la tarea
        $response = $this->patchJson(route('tasks.update', ['task_id' => $task->id]), ['title' => 'Test']);

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
