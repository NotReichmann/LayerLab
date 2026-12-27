<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_login_and_registration_forms(): void
    {
        $this->withoutVite();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to LayerLab')
            ->assertSee('auth-language-select');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create your account')
            ->assertSee('password_confirmation');
    }

    public function test_registration_persists_a_normalized_email_and_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Layer Maker',
            'email' => ' Maker@Example.com ',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
        ]);

        $response->assertRedirect(route('workspace'));
        $this->assertDatabaseHas('users', ['email' => 'maker@example.com']);
        $this->assertAuthenticated();
        $this->assertTrue(Hash::check(
            'correct-horse',
            User::query()->where('email', 'maker@example.com')->sole()->password,
        ));
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Layer Maker',
            'email' => 'maker@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'different-password',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['password']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_authenticates_an_existing_user_with_normalized_email(): void
    {
        $user = User::factory()->create(['email' => 'maker@example.com']);

        $response = $this->post(route('login.store'), [
            'email' => ' Maker@Example.com ',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('workspace'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create(['email' => 'maker@example.com']);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'maker@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_workspace_redirects_guests_to_login(): void
    {
        $this->get(route('workspace'))
            ->assertRedirect(route('login'));
    }
}
