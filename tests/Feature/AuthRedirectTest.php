<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_visiting_guest_routes_redirects_to_customer_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)->get('/')->assertRedirect(route('customer.dashboard'));
        $this->actingAs($customer)->get(route('login'))->assertRedirect(route('customer.dashboard'));
        $this->actingAs($customer)->get(route('register'))->assertRedirect(route('customer.dashboard'));
    }

    public function test_authenticated_mechanic_visiting_guest_routes_redirects_to_mechanic_dashboard(): void
    {
        $mechanic = User::create([
            'name' => 'Mechanic User',
            'email' => 'mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $this->actingAs($mechanic)->get('/')->assertRedirect(route('mechanic.dashboard'));
        $this->actingAs($mechanic)->get(route('login'))->assertRedirect(route('mechanic.dashboard'));
        $this->actingAs($mechanic)->get(route('register'))->assertRedirect(route('mechanic.dashboard'));
    }

    public function test_authenticated_admin_visiting_guest_routes_redirects_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('login'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('register'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_ignores_stale_intended_url_for_other_role(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer2@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $this->get(route('mechanic.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'email' => $customer->email,
            'password' => 'secret123',
        ])->assertRedirect(route('customer.dashboard'));
    }
}
