<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_admin_routes(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->get(route('users.create'))->assertRedirect(route('login'));
        $this->post(route('users.store'), [])->assertRedirect(route('login'));
    }

    public function test_non_admin_users_cannot_access_the_user_management_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    }

    public function test_admin_can_access_the_panel(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get(route('users.index'))->assertOk();
    }

    public function test_admin_can_sign_in(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'a-long-secure-password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'a-long-secure-password',
        ])->assertRedirect(route('users.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_credentials_cannot_open_an_admin_session(): void
    {
        $user = User::factory()->create([
            'password' => 'a-long-secure-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-long-secure-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_administrators_cannot_be_deleted_through_the_user_crud(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $anotherAdmin = User::factory()->create();
        $anotherAdmin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->delete(route('users.destroy', $anotherAdmin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $anotherAdmin->id]);
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
