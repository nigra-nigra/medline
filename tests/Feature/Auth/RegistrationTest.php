<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_new_patients_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'lastname' => 'Иванов',
            'firstname' => 'Иван',
            'middlename' => 'Иванович',
            'tel' => '+7 900 123-45-67',
            'email' => 'patient@example.com',
            'login' => 'patient01',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('appointment.create', absolute: false));

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'login' => 'patient01',
            'email' => 'patient@example.com',
            'role' => 'patient',
        ]);
    }

    public function test_registration_requires_all_profile_fields(): void
    {
        $this->post(route('register.store'), [
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['lastname', 'firstname', 'middlename', 'tel', 'email', 'login']);

        $this->assertGuest();
    }
}