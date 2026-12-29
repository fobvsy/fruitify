<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_user_registers_as_mahasiswa_even_if_role_tampered(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi Mahasiswa',
            'email' => 'budi@kampus.test',
            'phone' => '081234567890',
            'address' => 'Kos Melati',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@kampus.test',
            'role' => User::ROLE_MAHASISWA,
        ]);
    }

    public function test_admin_is_redirected_to_admin_dashboard_on_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@fruitify.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_mahasiswa_is_redirected_to_catalog_on_login(): void
    {
        $student = User::factory()->create([
            'email' => 'mhs@fruitify.test',
            'password' => 'password',
            'role' => User::ROLE_MAHASISWA,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_invalid_login_fails_gracefully(): void
    {
        User::factory()->create([
            'email' => 'mhs@fruitify.test',
            'password' => 'password',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'mhs@fruitify.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_middleware_blocks_unauthorized_access(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('cart.index'))->assertRedirect(route('login'));
        $this->get(route('categories.index'))->assertRedirect(route('login'));

        // Mahasiswa blocked from admin routes
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($student)->get(route('categories.index'))->assertForbidden();
        $this->actingAs($student)->get(route('products.create'))->assertForbidden();

        // Admin allowed on admin routes, blocked from mahasiswa-only cart
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('cart.index'))->assertForbidden();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('products.index'));

        $this->assertGuest();
    }
}
