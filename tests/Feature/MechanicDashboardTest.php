<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Message;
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
        $this->actingAs($customer)
            ->get(route('mechanic.spareparts.index'))
            ->assertForbidden();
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
        $response->assertSee('Service Queue');
        $response->assertSee('No bookings in this status.');
        $response->assertDontSee('Cancelled');
        $response->assertDontSee('Spareparts Catalog');
        $response->assertSee('aria-label="Mechanic navigation"', false);
        $response->assertSee('href="' . route('mechanic.spareparts.index') . '" class="btn gopit-cta-btn"', false);
        $response->assertDontSee('href="' . route('mechanic.dashboard') . '" class="btn', false);
    }

    public function test_mechanic_dashboard_styles_status_columns_by_booking_status(): void
    {
        $mechanic = User::create([
            'name' => 'Queue Mechanic',
            'email' => 'queue-mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);
        $customer = User::create([
            'name' => 'Queue Customer',
            'email' => 'queue-customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);
        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 2026 QUA',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2026,
        ]);

        $statuses = ['pending', 'confirmed', 'in_progress', 'completed'];
        foreach ($statuses as $index => $status) {
            Booking::create([
                'motorcycle_id' => $motorcycle->id,
                'booking_date' => '2026-12-26',
                'queue_number' => $index + 1,
                'status' => $status,
            ]);
        }

        $response = $this->actingAs($mechanic)->get(route('mechanic.dashboard'));

        $response->assertOk();
        foreach ($statuses as $status) {
            $response->assertSee('class="gopit-lane gopit-lane--' . $status . '"', false);
        }
        $response->assertDontSee('gopit-queue-card--', false);
    }

    public function test_mechanic_can_filter_bookings_by_service_date(): void
    {
        $mechanic = User::create([
            'name' => 'Mechanic Date',
            'email' => 'mechanic-date@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $customer = User::create([
            'name' => 'Date Customer',
            'email' => 'date-customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 2026 DAT',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2026,
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => '2026-12-25',
            'queue_number' => 1,
            'complaint' => 'Visible on selected date',
            'status' => 'pending',
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => '2026-12-26',
            'queue_number' => 2,
            'complaint' => 'Not visible on selected date',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($mechanic)->get(route('mechanic.dashboard', ['date' => '2026-12-25']));

        $response->assertStatus(200);
        $response->assertSee('Visible on selected date');
        $response->assertDontSee('Not visible on selected date');
        $response->assertSee('2026-12-25');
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

        $this->actingAs($mechanic)
            ->get(route('mechanic.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Queue #1')
            ->assertSee('CVT vibration')
            ->assertSee('Save service update');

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
            ->assertRedirect(route('mechanic.bookings.show', $booking));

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
            ->assertRedirect(route('mechanic.bookings.show', $booking));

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
            ->assertRedirect(route('mechanic.bookings.show', $booking));

        $this->assertDatabaseHas('messages', [
            'sender_id' => $mechanic->id,
            'body' => 'Your bike is ready for pickup.',
        ]);
    }

    public function test_mechanic_can_view_spareparts_catalog_without_crud_actions(): void
    {
        $mechanic = User::create([
            'name' => 'Catalog Mechanic',
            'email' => 'catalog-mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $sparepart = Sparepart::create([
            'name' => 'Oil Filter',
            'description' => 'Standard filter',
            'price' => 35000,
        ]);

        $response = $this->actingAs($mechanic)->get(route('mechanic.spareparts.index'));

        $response->assertStatus(200);
        $response->assertSee('Spareparts Catalog');
        $response->assertSee('Oil Filter');
        $response->assertSee('Standard filter');
        $response->assertSee('Rp 35.000');
        $response->assertSee('href="' . route('mechanic.spareparts.index') . '" class="btn gopit-cta-btn"', false);
        $response->assertSee('aria-current="page"', false);

        $this->actingAs($mechanic)
            ->get(route('mechanic.dashboard'))
            ->assertOk()
            ->assertDontSee('Oil Filter');

        $this->actingAs($mechanic)
            ->post('/mechanic/spareparts', [
                'name' => 'Blocked Part',
                'price' => 20000,
            ])
            ->assertStatus(405);

        $this->actingAs($mechanic)
            ->patch('/mechanic/spareparts/' . $sparepart->id, [
                'name' => 'Updated Name',
                'price' => 45000,
            ])
            ->assertNotFound();

        $this->actingAs($mechanic)
            ->delete('/mechanic/spareparts/' . $sparepart->id)
            ->assertNotFound();

        $this->assertDatabaseHas('spareparts', [
            'id' => $sparepart->id,
            'name' => 'Oil Filter',
            'price' => 35000,
        ]);
    }

    public function test_mechanic_poll_reads_new_messages_from_booking_conversation(): void
    {
        $assignedMechanic = User::create([
            'name' => 'Assigned Mechanic',
            'email' => 'assigned-poll@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);
        $actingMechanic = User::create([
            'name' => 'Cover Mechanic',
            'email' => 'cover-poll@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);
        $customer = User::create([
            'name' => 'Chat Poll Customer',
            'email' => 'chat-poll-customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);
        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 8277 POL',
            'brand' => 'Honda',
            'model' => 'PCX',
            'year' => 2025,
        ]);
        $booking = Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $assignedMechanic->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 1,
            'status' => 'in_progress',
        ]);
        $conversation = Conversation::create([
            'customer_id' => $customer->id,
            'mechanic_id' => $assignedMechanic->id,
        ]);
        $previousMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $customer->id,
            'body' => 'Can I pick it up today?',
        ]);

        $this->actingAs($actingMechanic)
            ->post(route('mechanic.messages.store'), [
                'customer_id' => $customer->id,
                'booking_id' => $booking->id,
                'body' => 'Yes, it will be ready soon.',
            ])
            ->assertRedirect(route('mechanic.bookings.show', $booking));

        $this->actingAs($assignedMechanic)
            ->getJson(route('mechanic.messages.poll', [
                'booking' => $booking->id,
                'after_id' => $previousMessage->id,
            ]))
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'Yes, it will be ready soon.')
            ->assertJsonPath('messages.0.sender_name', 'Cover Mechanic')
            ->assertJsonCount(1, 'messages');
    }

    public function test_mechanic_dashboard_shows_completed_counts_for_logged_in_mechanic(): void
    {
        $mechanic = User::create([
            'name' => 'Logged In Mechanic',
            'email' => 'logged-mech@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $otherMechanic = User::create([
            'name' => 'Other Mechanic',
            'email' => 'other-mech@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $customer = User::create([
            'name' => 'Stats Customer',
            'email' => 'stats-cust@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 8888 STS',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2025,
        ]);

        $now = now('Asia/Jakarta');

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => $now->toDateString(),
            'queue_number' => 1,
            'status' => 'completed',
            'completed_at' => $now->copy()->utc(),
        ]);

        $sameWeekDifferentDay = $now->copy()->startOfWeek()->isSameDay($now)
            ? $now->copy()->startOfWeek()->addDay()
            : $now->copy()->startOfWeek();

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => $sameWeekDifferentDay->toDateString(),
            'queue_number' => 2,
            'status' => 'completed',
            'completed_at' => $sameWeekDifferentDay->utc(),
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $otherMechanic->id,
            'booking_date' => $now->toDateString(),
            'queue_number' => 3,
            'status' => 'completed',
            'completed_at' => $now->copy()->utc(),
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => $now->toDateString(),
            'queue_number' => 4,
            'status' => 'in_progress',
            'completed_at' => null,
        ]);

        $response = $this->actingAs($mechanic)->get(route('mechanic.dashboard'));

        $response->assertOk();
        $response->assertSee('Completed Today');
        $response->assertSee('Completed This Week');
        $response->assertSee('Completed This Month');
        $response->assertViewHas('completedStats', function (array $stats) use ($sameWeekDifferentDay, $now) {
            return $stats['today'] === 1
                && $stats['week'] === 2
                && $stats['month'] === ($sameWeekDifferentDay->month === $now->month ? 2 : 1);
        });
    }
}
