<?php

namespace Tests\Feature\App\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    // ======================================================================
    // PRUEBAS DE VALIDACIÓN Y PERSISTENCIA (REGISTRO)
    // ======================================================================

    public function test_register_creates_user_and_returns_token_on_success(): void
    {
        $userData = [
            'name' => 'Test',
            'lastname' => 'User',
            'email' => 'test@example.com',
            'password' => 'Password123*',
            'password_confirmation' => 'Password123*',
        ];

        $response = $this->postJson('/api/register', $userData);

        // Prueba de respuesta HTTP (201 Created)
        $response->assertStatus(201)
            ->assertJsonStructure(['user', 'access_token', 'token_type']);

        // Prueba de Base de Datos (Persistencia)
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_register_fails_if_validation_rules_are_not_met(): void
    {
        $userData = ['email' => 'not-an-email', 'password' => 'short'];

        $response = $this->postJson('/api/register', $userData);

        // Prueba de Validación
        $response->assertStatus(422)
            ->assertJsonValidationErrorFor('name')
            ->assertJsonValidationErrorFor('lastname')
            ->assertJsonValidationErrorFor('email')
            ->assertJsonValidationErrorFor('password');
    }

    // ======================================================================
    // PRUEBAS DE AUTENTICACIÓN (LOGIN, LOGOUT, ME)
    // ======================================================================

    public function test_login_returns_token_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'name' => 'Test',
            'lastname' => 'User',
            'email' => 'test@mail.com',
            'password' => bcrypt('Password123*'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Password123*',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['user', 'access_token']);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Wrong-password123',
        ]);

        // Prueba de manejo de excepciones/errores
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Invalid credentials']);
    }

    public function test_protected_routes_are_inaccessible_to_guests(): void
    {
        // Prueba de Autorización: rutas protegidas no son accesibles
        $this->getJson('/api/me')->assertStatus(401);
        $this->postJson('/api/logout')->assertStatus(401);
    }

    public function test_authenticated_user_can_fetch_their_details(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user); // Autentica al usuario para la prueba

        $response = $this->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJson(['email' => $user->email]);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/logout');

        $response->assertStatus(200);
        $this->assertCount(0, $user->fresh()->tokens);
    }
}
