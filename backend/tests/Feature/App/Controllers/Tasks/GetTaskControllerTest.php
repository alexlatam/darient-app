<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GetTaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_it_retrieves_a_task_successfully_for_the_owner(): void
    {
        // Arrange: Creamos un usuario y una tarea que le pertenece
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);

        // Act: El dueño de la tarea intenta obtenerla
        $response = $this->actingAs($owner)
            ->getJson(route('tasks.show', ['task_id' => $task->id]));

        // Assert: Verificamos que la respuesta sea 200 OK
        $response->assertStatus(200);

        // Assert: Verificamos la estructura exacta del JSON devuelto por los Resources
        $response->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'content',
                'is_completed',
                'user' => [
                    'id',
                    'name',
                    'email',
                ],
            ],
        ]);

        // Assert: Verificamos que los datos devueltos son correctos
        $response->assertJson([
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'user' => [
                    'id' => $owner->id,
                    'email' => $owner->email,
                ],
            ],
        ]);
    }

    public function test_it_returns_a_not_found_error_for_a_non_existent_task(): void
    {
        // Arrange: Un usuario autenticado y un ID de tarea que no existe
        $user = User::factory()->create();
        $nonExistentTaskId = $this->faker->uuid;

        // Act: El usuario intenta obtener una tarea que no existe
        $response = $this->actingAs($user)
            ->getJson(route('tasks.show', ['task_id' => $nonExistentTaskId]));

        // Assert: El FormRequest (FindTaskRequest) o el UseCase devuelven un 404
        $response->assertStatus(404);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Arrange: Creamos una tarea cualquiera
        $task = Task::factory()->create(['user_id' => User::factory()->create()->id]);

        // Act: Un usuario no autenticado (invitado) intenta obtener la tarea
        $response = $this->getJson(route('tasks.show', ['task_id' => $task->id]));

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
