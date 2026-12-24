<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_onboarding_when_customer_has_no_motorcycles(): void
    {
        $customer = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Add your first motorcycle');
        $response->assertSee('Add Motorcycle');
        $response->assertDontSee('Honda Vario 160');
        $response->assertDontSee('B 4821 KTP');
    }

    public function test_dashboard_shows_real_motorcycle_and_empty_service_states_when_motorcycle_exists(): void
    {
        $customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'D 1234 ABC',
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2024,
        ]);

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Add your first motorcycle');
        $response->assertSee('Yamaha NMAX (2024)');
        $response->assertSee('D 1234 ABC');
        $response->assertSee('No active service');
        $response->assertSee('No completed services yet');
    }

    public function test_dashboard_shows_active_and_completed_bookings_from_database(): void
    {
        $customer = User::create([
            'name' => 'Citra Dewi',
            'email' => 'citra@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 9988 XYZ',
            'brand' => 'Honda',
            'model' => 'PCX 160',
            'year' => 2025,
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 2,
            'complaint' => 'Check rear brake pad',
            'status' => 'in_progress',
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->subMonth()->toDateString(),
            'queue_number' => 1,
            'status' => 'completed',
            'mechanic_notes' => 'Oil change and CVT cleaning',
            'odometer' => 8500,
        ]);

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Queue #2');
        $response->assertSee('Check rear brake pad');
        $response->assertSee('Oil change and CVT cleaning');
        $response->assertSee('8.500 km');
    }
}
