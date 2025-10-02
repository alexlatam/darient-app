<?php

namespace Tests\Feature\App\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Prueba que la contraseña se hashea automáticamente al crear un usuario.
     */
    public function test_password_is_hashed_on_creation(): void
    {
        // Prueba de lógica del modelo
        $user = User::factory()->create([
            'password' => 'plain-text-password',
        ]);

        // Verifica que la contraseña en la BD no es el texto plano
        $this->assertNotEquals('plain-text-password', $user->password);

        // Verifica que el hash corresponde con la contraseña original
        $this->assertTrue(Hash::check('plain-text-password', $user->password));
    }
}
