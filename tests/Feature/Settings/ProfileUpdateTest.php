<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('profile.edit'))->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test('pages::settings.profile')
            ->set('lastname', 'Петров')
            ->set('firstname', 'Пётр')
            ->set('middlename', 'Петрович')
            ->set('tel', '+7 900 000-11-22')
            ->set('email', 'petr@example.com')
            ->set('login', 'petr01')
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertEquals('Петров', $user->lastname);
        $this->assertEquals('Пётр', $user->firstname);
        $this->assertEquals('Петрович', $user->middlename);
        $this->assertEquals('+7 900 000-11-22', $user->tel);
        $this->assertEquals('petr@example.com', $user->email);
        $this->assertEquals('petr01', $user->login);
    }

    public function test_profile_requires_all_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test('pages::settings.profile')
            ->set('lastname', '')
            ->set('firstname', '')
            ->set('middlename', '')
            ->set('tel', '')
            ->set('email', '')
            ->set('login', '')
            ->call('updateProfileInformation')
            ->assertHasErrors(['lastname', 'firstname', 'middlename', 'tel', 'email', 'login']);
    }

    public function test_login_must_be_unique(): void
    {
        User::factory()->create(['login' => 'taken']);

        $this->actingAs(User::factory()->create());

        Livewire::test('pages::settings.profile')
            ->set('login', 'taken')
            ->call('updateProfileInformation')
            ->assertHasErrors(['login']);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test('pages::settings.delete-user-modal')
            ->set('password', 'password')
            ->call('deleteUser')
            ->assertHasNoErrors()
            ->assertRedirect('/');

        $this->assertNull($user->fresh());
        $this->assertFalse(auth()->check());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test('pages::settings.delete-user-modal')
            ->set('password', 'wrong-password')
            ->call('deleteUser')
            ->assertHasErrors(['password']);

        $this->assertNotNull($user->fresh());
    }
}