<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DeleteTaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_it_deletes_a_task_successfully_for_the_owner(): void
    {
        // Arrange: Creamos un usuario y una tarea que le pertenece
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);

        // Act: El dueño de la tarea intenta eliminarla
        $response = $this->actingAs($owner)
            ->deleteJson(route('tasks.delete', ['task_id' => $task->id]));

        // Assert: Verificamos que la respuesta sea 204 No Content
        $response->assertStatus(204);

        // Assert: Verificamos que la tarea fue eliminada de la base de datos
        // Si usas Soft Deletes, cambia esto por assertSoftDeleted()
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_it_returns_a_forbidden_error_when_user_is_not_the_owner(): void
    {
        // Arrange: Creamos el dueño de la tarea, la tarea, y otro usuario
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);
        $notTheOwner = User::factory()->create();

        // Act: El usuario no autorizado intenta eliminar la tarea
        $response = $this->actingAs($notTheOwner)
            ->deleteJson(route('tasks.delete', ['task_id' => $task->id]));

        // Assert: Verificamos la respuesta de acceso prohibido (asumiendo que tu use case lanza una excepción con código 403)
        $response->assertStatus(403);
        $response->assertJson(['error' => 'You are not the owner of this task.']); // Ajusta este mensaje al de tu excepción

        // Assert: Nos aseguramos que la tarea NO fue eliminada de la BD
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_it_returns_a_not_found_error_for_a_non_existent_task(): void
    {
        // Arrange: Un usuario autenticado y un ID de tarea que no existe
        $user = User::factory()->create();
        $nonExistentTaskId = $this->faker->uuid();

        // Act: El usuario intenta eliminar una tarea que no existe
        $response = $this->actingAs($user)
            ->deleteJson(route('tasks.delete', ['task_id' => $nonExistentTaskId]));

        // Assert: Laravel (a través del FindTaskRequest) devuelve un 404
        $response->assertStatus(404);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Arrange: Creamos una tarea cualquiera
        $task = Task::factory()->create(['user_id' => User::factory()->create()->id]);

        // Act: Un usuario no autenticado intenta acceder al endpoint
        $response = $this->deleteJson(route('tasks.delete', ['task_id' => $task->id]));

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
