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
}
