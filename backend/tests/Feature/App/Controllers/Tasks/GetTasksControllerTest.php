<?php

namespace Tests\Feature\App\Controllers\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetTasksControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_retrieves_a_list_of_tasks_for_the_authenticated_user(): void
    {
        // Arrange: Creamos un usuario y 3 tareas que le pertenecen
        $user = User::factory()->create();
        Task::factory()->count(3)->create(['user_id' => $user->id]);

        // Act: El usuario autenticado solicita la lista de tareas
        $response = $this->actingAs($user)
            ->getJson(route('tasks.all'));

        // Assert: Verificamos que la respuesta sea 200 OK
        $response->assertStatus(200);

        // Assert: Verificamos que la respuesta contenga 3 tareas en el array 'data'
        $response->assertJsonCount(3, 'data');

        // Assert: Verificamos la estructura de los datos devueltos por el TaskResource
        $response->assertJsonStructure([
            'data' => [
                '*' => [ // El asterisco significa "cada elemento en el array"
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
            ],
        ]);
    }

    public function test_it_returns_an_empty_list_when_the_user_has_no_tasks(): void
    {
        // Arrange: Creamos un usuario pero no le asignamos ninguna tarea
        $userWithNoTasks = User::factory()->create();

        // Act: El usuario sin tareas solicita la lista
        $response = $this->actingAs($userWithNoTasks)
            ->getJson(route('tasks.all'));

        // Assert: Verificamos que la respuesta sea 200 OK
        $response->assertStatus(200);

        // Assert: Verificamos que el array 'data' esté vacío
        $response->assertJsonCount(0, 'data');
        $response->assertJson(['data' => []]);
    }

    public function test_it_returns_an_unauthorized_error_for_unauthenticated_users(): void
    {
        // Act: Un usuario no autenticado (invitado) intenta obtener la lista de tareas
        $response = $this->getJson(route('tasks.all'));

        // Assert: El middleware de autenticación debe devolver un 401
        $response->assertStatus(401);
    }
}
