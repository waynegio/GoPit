<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingSparepart;
use App\Models\Motorcycle;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $mechanic = User::create([
            'name' => 'Mechanic User',
            'email' => 'mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $sparepart = Sparepart::create([
            'name' => 'Spark Plug',
            'price' => 25000,
        ]);

        foreach ([$customer, $mechanic] as $user) {
            $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.mechanics.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.spareparts.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.customers.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.bookings.index'))->assertForbidden();
            $this->actingAs($user)->post(route('admin.mechanics.store'), [])->assertForbidden();
            $this->actingAs($user)->patch(route('admin.mechanics.update', $mechanic), [])->assertForbidden();
            $this->actingAs($user)->delete(route('admin.mechanics.destroy', $mechanic))->assertForbidden();
            $this->actingAs($user)->post(route('admin.spareparts.store'), [])->assertForbidden();
            $this->actingAs($user)->patch(route('admin.spareparts.update', $sparepart), [])->assertForbidden();
            $this->actingAs($user)->delete(route('admin.spareparts.destroy', $sparepart))->assertForbidden();
        }
    }

    public function test_admin_dashboard_shows_summary_links_and_management_pages_have_empty_states(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Admin Overview');
        $response->assertSee(route('admin.mechanics.index'), false);
        $response->assertSee(route('admin.spareparts.index'), false);
        $response->assertSee(route('admin.customers.index'), false);
        $response->assertSee(route('admin.bookings.index'), false);
        $response->assertSee('aria-label="Admin navigation"', false);
        $response->assertDontSee('>Overview</a>', false);
        $response->assertSee('aria-label="Mechanics"', false);
        $response->assertSee('aria-label="Spareparts"', false);
        $response->assertSee('aria-label="Customers"', false);
        $response->assertSee('aria-label="Booking history"', false);
        $response->assertSee('No bookings yet');
        $response->assertDontSee('No mechanic accounts yet');

        $this->actingAs($admin)->get(route('admin.mechanics.index'))
            ->assertOk()
            ->assertSee('No mechanic accounts yet')
            ->assertSee('Add Mechanic')
            ->assertSee('data-bs-target="#addMechanicModal"', false)
            ->assertSee('id="addMechanicModal"', false)
            ->assertDontSee('Mechanic Accounts</h2>', false);
        $this->actingAs($admin)->get(route('admin.spareparts.index'))
            ->assertOk()
            ->assertSee('No spareparts in catalog')
            ->assertSee('Add Sparepart')
            ->assertSee('data-bs-target="#addSparepartModal"', false)
            ->assertSee('id="addSparepartModal"', false)
            ->assertDontSee('Spareparts Catalog</h2>', false);
        $this->actingAs($admin)->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee('No customers registered');
        $this->actingAs($admin)->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('No bookings recorded');
    }

    public function test_admin_can_review_customer_and_booking_rows(): void
    {
        $admin = $this->createAdmin();
        $customer = User::create([
            'name' => 'Workshop Customer',
            'email' => 'workshop-customer@example.com',
            'phone' => '08123456789',
            'password' => 'secret123',
            'role' => 'customer',
        ]);
        $mechanic = User::create([
            'name' => 'Workshop Mechanic',
            'email' => 'workshop-mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);
        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 4455 ADM',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2025,
        ]);
        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => '2026-12-25',
            'booking_time' => '10:00',
            'queue_number' => 3,
            'complaint' => 'Check rear brake',
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee('Workshop Customer')
            ->assertSee('workshop-customer@example.com')
            ->assertSee('1');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('Workshop Customer')
            ->assertSee('Workshop Mechanic')
            ->assertSee('Check rear brake')
            ->assertSee('10:00')
            ->assertSee('Confirmed');
    }

    public function test_admin_can_crud_mechanic_accounts(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.mechanics.store'), [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@gopit.test',
                'phone' => '081234567890',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.mechanics.index'));

        $mechanic = User::where('email', 'rizky@gopit.test')->firstOrFail();
        $this->assertSame('mechanic', $mechanic->role);
        $this->assertTrue(Hash::check('password123', $mechanic->password));

        $this->actingAs($admin)
            ->get(route('admin.mechanics.index'))
            ->assertOk()
            ->assertSee('Rizky Pratama')
            ->assertSee('rizky@gopit.test');

        $this->actingAs($admin)
            ->patch(route('admin.mechanics.update', $mechanic), [
                'name' => 'Rizky Updated',
                'email' => 'rizky.updated@gopit.test',
                'phone' => '081299998888',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.mechanics.index'));

        $mechanic->refresh();
        $this->assertSame('Rizky Updated', $mechanic->name);
        $this->assertSame('rizky.updated@gopit.test', $mechanic->email);
        $this->assertTrue(Hash::check('password123', $mechanic->password));

        $this->actingAs($admin)
            ->patch(route('admin.mechanics.update', $mechanic), [
                'name' => 'Rizky Updated',
                'email' => 'rizky.updated@gopit.test',
                'phone' => '081299998888',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertRedirect(route('admin.mechanics.index'));

        $mechanic->refresh();
        $this->assertTrue(Hash::check('newsecret123', $mechanic->password));

        $customer = User::create([
            'name' => 'Not Mechanic',
            'email' => 'not-mechanic@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.mechanics.destroy', $customer))
            ->assertNotFound();

        $this->actingAs($admin)
            ->delete(route('admin.mechanics.destroy', $mechanic))
            ->assertRedirect(route('admin.mechanics.index'));

        $this->assertDatabaseMissing('users', ['id' => $mechanic->id]);
    }

    public function test_admin_can_crud_spareparts_and_cannot_delete_used_sparepart(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.spareparts.store'), [
                'name' => 'Oil Filter',
                'price' => 35000,
                'description' => 'Standard filter',
            ])
            ->assertRedirect(route('admin.spareparts.index'));

        $sparepart = Sparepart::where('name', 'Oil Filter')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.spareparts.update', $sparepart), [
                'name' => 'Premium Oil Filter',
                'price' => 45000,
                'description' => 'Premium filter',
            ])
            ->assertRedirect(route('admin.spareparts.index'));

        $this->assertDatabaseHas('spareparts', [
            'id' => $sparepart->id,
            'name' => 'Premium Oil Filter',
            'price' => 45000,
            'description' => 'Premium filter',
        ]);

        $customer = User::create([
            'name' => 'Bike Owner',
            'email' => 'owner@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 1234 SP',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2024,
        ]);

        $booking = Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 1,
            'status' => 'completed',
        ]);

        $bookingSparepart = BookingSparepart::create([
            'booking_id' => $booking->id,
            'sparepart_id' => $sparepart->id,
            'quantity' => 1,
            'price' => 45000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.spareparts.destroy', $sparepart))
            ->assertRedirect(route('admin.spareparts.index'))
            ->assertSessionHasErrors('deleteSparepart');

        $this->assertDatabaseHas('spareparts', ['id' => $sparepart->id]);

        $bookingSparepart->delete();

        $this->actingAs($admin)
            ->delete(route('admin.spareparts.destroy', $sparepart))
            ->assertRedirect(route('admin.spareparts.index'));

        $this->assertDatabaseMissing('spareparts', ['id' => $sparepart->id]);
    }
}
