<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders_required_user_fields(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Create your account');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="phone"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
        $response->assertSee(route('login'), false);
    }

    public function test_customer_can_register_with_valid_data(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'role' => 'customer',
        ]);
    }

    public function test_customer_can_register_without_optional_phone(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'phone' => null,
            'role' => 'customer',
        ]);
    }

    public function test_register_validates_unique_email_and_password_confirmation(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'taken@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $response = $this->from(route('register'))->post(route('register.post'), [
            'name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }
}
