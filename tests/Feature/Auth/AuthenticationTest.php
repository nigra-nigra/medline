<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('appointment.create'))->assertRedirect(route('login'));
    }

    public function test_users_can_authenticate_using_login_field(): void
    {
        $user = User::factory()->create(['login' => 'patient1']);

        $response = $this->post(route('login.store'), [
            'login' => 'patient1',
            'password' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('appointment.create', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_redirected_to_records_after_login(): void
    {
        $admin = User::factory()->admin()->create(['login' => 'administrator']);

        $response = $this->post(route('login.store'), [
            'login' => 'administrator',
            'password' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.records', absolute: false));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        User::factory()->create(['login' => 'patient1']);

        $response = $this->post(route('login.store'), [
            'login' => 'patient1',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}