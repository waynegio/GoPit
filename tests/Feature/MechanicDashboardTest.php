<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Motorcycle;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MechanicDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_mechanic_dashboard(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('mechanic.dashboard'))
            ->assertStatus(403);
    }

    public function test_mechanic_dashboard_renders_bookings_and_empty_states(): void
    {
        $mechanic = User::create([
            'name' => 'Mechanic Admin',
            'email' => 'mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $response = $this->actingAs($mechanic)->get(route('mechanic.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Workshop Queue');
        $response->assertSee('No bookings found');
        $response->assertSee('No spareparts in catalog');
    }

    public function test_mechanic_can_update_booking_status_add_sparepart_and_message_customer(): void
    {
        $mechanic = User::create([
            'name' => 'Mechanic Admin',
            'email' => 'mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $customer = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 1234 XYZ',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2025,
        ]);

        $booking = Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 1,
            'complaint' => 'CVT vibration',
            'status' => 'pending',
        ]);

        $sparepart = Sparepart::create([
            'name' => 'Roller Set',
            'price' => 85000,
        ]);

        $this->actingAs($mechanic)
            ->patch(route('mechanic.bookings.update', $booking), [
                'status' => 'completed',
                'odometer' => 12500,
                'mechanic_notes' => 'Replaced roller set',
            ])
            ->assertRedirect(route('mechanic.dashboard', ['booking' => $booking->id]));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'mechanic_id' => $mechanic->id,
            'status' => 'completed',
            'odometer' => 12500,
            'mechanic_notes' => 'Replaced roller set',
        ]);

        $this->assertDatabaseHas('booking_status_logs', [
            'booking_id' => $booking->id,
            'changed_by' => $mechanic->id,
            'status' => 'completed',
        ]);

        $this->actingAs($mechanic)
            ->post(route('mechanic.bookings.spareparts.store', $booking), [
                'sparepart_id' => $sparepart->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('mechanic.dashboard', ['booking' => $booking->id]));

        $this->assertDatabaseHas('booking_spareparts', [
            'booking_id' => $booking->id,
            'sparepart_id' => $sparepart->id,
            'quantity' => 2,
            'price' => 85000,
        ]);

        $this->actingAs($mechanic)
            ->post(route('mechanic.messages.store'), [
                'customer_id' => $customer->id,
                'booking_id' => $booking->id,
                'body' => 'Your bike is ready for pickup.',
            ])
            ->assertRedirect(route('mechanic.dashboard', ['booking' => $booking->id]));

        $this->assertDatabaseHas('messages', [
            'sender_id' => $mechanic->id,
            'body' => 'Your bike is ready for pickup.',
        ]);
    }
}
