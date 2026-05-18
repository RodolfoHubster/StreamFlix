<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function register_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk()->assertSee('Crear cuenta');
    }

    /** @test */
    public function login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    /** @test */
    public function user_can_register(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Andrey',
            'email'                 => 'andrey@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'andrey@example.com']);
    }

    /** @test */
    public function registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);

        $response = $this->post('/register', [
            'name'                  => 'Otro',
            'email'                 => 'dup@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email'    => 'login@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'email'    => 'login@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email'    => 'login@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'email'    => 'login@example.com',
            'password' => 'WRONG',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
