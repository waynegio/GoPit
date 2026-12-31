<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingSparepart;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Motorcycle;
use App\Models\Sparepart;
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

        $this->actingAs($customer)
            ->get(route('customer.active-service'))
            ->assertOk()
            ->assertSee('No motorcycles registered');
    }

    public function test_customer_can_book_service_with_arrival_time(): void
    {
        $customer = User::create([
            'name' => 'Arrival Customer',
            'email' => 'arrival@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 2500 ARR',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2026,
        ]);

        $response = $this->actingAs($customer)->post(route('customer.bookings.store'), [
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '13:00',
            'complaint' => 'Check engine temperature',
        ]);

        $response->assertSessionHas('status');
        $this->assertDatabaseHas('bookings', [
            'motorcycle_id' => $motorcycle->id,
            'booking_time' => '13:00',
            'status' => 'pending',
            'mechanic_id' => null,
        ]);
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
        $response->assertSee('No completed services yet');
        $response->assertSee('No active service booking.');
        $response->assertDontSee('aria-label="Service progress"', false);
        $response->assertDontSee('Queue #');

        $this->actingAs($customer)
            ->get(route('customer.active-service'))
            ->assertOk()
            ->assertSee('No active service');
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
        $response->assertSee('View Active Service');
        $response->assertSee('aria-label="Service progress"', false);
        $response->assertSee('In Progress');
        $response->assertSee('aria-current="step"', false);
        $response->assertSee('aria-label="Active service"', false);
        $response->assertDontSee('aria-label="Messages with mechanic"', false);
        $response->assertSee('Check rear brake pad');
        $response->assertSee('Oil change and CVT cleaning');
        $response->assertSee('8.500 km');

        $this->actingAs($customer)
            ->get(route('customer.active-service', ['motorcycle' => $motorcycle->id]))
            ->assertOk()
            ->assertSee('Queue #2')
            ->assertSee('Check rear brake pad');
    }

    public function test_active_service_shows_mechanic_messages_and_message_form(): void
    {
        $customer = User::create([
            'name' => 'Dimas Putra',
            'email' => 'dimas@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $mechanic = User::create([
            'name' => 'Rafi Mechanic',
            'email' => 'rafi@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 7788 OPX',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2025,
        ]);

        $booking = Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 4,
            'complaint' => 'Engine idle is unstable',
            'status' => 'in_progress',
        ]);

        $conversation = Conversation::create([
            'customer_id' => $customer->id,
            'mechanic_id' => $mechanic->id,
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $mechanic->id,
            'body' => 'We are checking the throttle response now.',
        ]);

        $response = $this->actingAs($customer)->get(route('customer.active-service', ['motorcycle' => $motorcycle->id]));

        $response->assertStatus(200);
        $response->assertSee('Messages');
        $response->assertSee('with Rafi Mechanic');
        $response->assertSee('We are checking the throttle response now.');
        $response->assertSee('WIB');
        $response->assertSee('Message mechanic');
        $response->assertSee('Send message');
        $response->assertSee('Back to dashboard');
        $response->assertSee('gopit-active-service-motorcycle-select', false);
    }

    public function test_customer_can_send_message_to_assigned_mechanic(): void
    {
        $customer = User::create([
            'name' => 'Eka Wijaya',
            'email' => 'eka@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $mechanic = User::create([
            'name' => 'Sandi Mechanic',
            'email' => 'sandi@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 7789 OPX',
            'brand' => 'Yamaha',
            'model' => 'Aerox',
            'year' => 2024,
        ]);

        $response = $this->actingAs($customer)->post(route('customer.messages.store'), [
            'mechanic_id' => $mechanic->id,
            'motorcycle_id' => $motorcycle->id,
            'body' => 'Please check the front brake.',
        ]);

        $response->assertRedirect(route('customer.active-service', ['motorcycle' => $motorcycle->id]));
        $this->assertDatabaseHas('messages', [
            'sender_id' => $customer->id,
            'body' => 'Please check the front brake.',
        ]);
    }

    public function test_customer_message_poll_returns_only_new_messages_for_their_motorcycle(): void
    {
        $customer = User::create([
            'name' => 'Polling Customer',
            'email' => 'polling-customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);
        $mechanic = User::create([
            'name' => 'Polling Mechanic',
            'email' => 'polling-mechanic@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 4455 POL',
            'brand' => 'Honda',
            'model' => 'Vario',
            'year' => 2025,
        ]);
        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 1,
            'status' => 'in_progress',
        ]);
        $conversation = Conversation::create([
            'customer_id' => $customer->id,
            'mechanic_id' => $mechanic->id,
        ]);
        $previousMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $mechanic->id,
            'body' => 'Earlier update',
        ]);
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $mechanic->id,
            'body' => 'New update',
        ]);

        $pollResponse = $this->actingAs($customer)
            ->getJson(route('customer.messages.poll', [
                'motorcycle' => $motorcycle->id,
                'after_id' => $previousMessage->id,
            ]))
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'New update')
            ->assertJsonCount(1, 'messages');
        $this->assertStringEndsWith(' WIB', $pollResponse->json('messages.0.sent_at'));

        $otherCustomer = User::create([
            'name' => 'Other Customer',
            'email' => 'other-poll-customer@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);
        $otherMotorcycle = Motorcycle::create([
            'user_id' => $otherCustomer->id,
            'plate_number' => 'B 9944 POL',
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2025,
        ]);

        $this->getJson(route('customer.messages.poll', $otherMotorcycle))
            ->assertNotFound();
    }

    public function test_customer_dashboard_links_to_dedicated_service_history_page(): void
    {
        $customer = User::create([
            'name' => 'History Link Customer',
            'email' => 'history-link@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 1122 HIS',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2024,
        ]);

        Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'booking_date' => now()->subWeek()->toDateString(),
            'queue_number' => 1,
            'status' => 'completed',
            'mechanic_notes' => 'Tune-up complete',
        ]);

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertOk();
        $response->assertSee(route('customer.history'), false);
        $response->assertDontSee('serviceHistoryModal', false);
    }

    public function test_service_history_page_shows_full_details_and_spareparts_used(): void
    {
        $customer = User::create([
            'name' => 'History Customer',
            'email' => 'history@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $otherCustomer = User::create([
            'name' => 'Other History Customer',
            'email' => 'other-history@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $mechanic = User::create([
            'name' => 'Bima Mechanic',
            'email' => 'bima@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $vario = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 4411 VAR',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2024,
        ]);

        $nmax = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 5522 NMX',
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2023,
        ]);

        $otherBike = Motorcycle::create([
            'user_id' => $otherCustomer->id,
            'plate_number' => 'B 9999 OTH',
            'brand' => 'Suzuki',
            'model' => 'Address',
            'year' => 2022,
        ]);

        $oil = Sparepart::create([
            'name' => 'MPX2 Engine Oil',
            'description' => 'Synthetic 0.8L',
            'price' => 55000,
        ]);

        $brakePad = Sparepart::create([
            'name' => 'Front Brake Pad',
            'description' => 'Original disc pad',
            'price' => 65000,
        ]);

        $completedBooking = Booking::create([
            'motorcycle_id' => $vario->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => '2026-11-10',
            'booking_time' => '10:00',
            'queue_number' => 2,
            'complaint' => 'Brake squeaking and oil due',
            'status' => 'completed',
            'mechanic_notes' => 'Replaced oil and front brake pad.',
            'odometer' => 12450,
            'next_service_date' => '2027-02-10',
            'next_service_km' => 14500,
            'completed_at' => '2026-11-10 07:30:00',
        ]);

        BookingSparepart::create([
            'booking_id' => $completedBooking->id,
            'sparepart_id' => $oil->id,
            'quantity' => 1,
            'price' => 55000,
        ]);

        BookingSparepart::create([
            'booking_id' => $completedBooking->id,
            'sparepart_id' => $brakePad->id,
            'quantity' => 2,
            'price' => 65000,
        ]);

        Booking::create([
            'motorcycle_id' => $nmax->id,
            'booking_date' => '2026-12-01',
            'queue_number' => 1,
            'complaint' => 'Vibration on acceleration',
            'status' => 'pending',
        ]);

        Booking::create([
            'motorcycle_id' => $otherBike->id,
            'booking_date' => '2026-11-01',
            'queue_number' => 5,
            'complaint' => 'Private other booking',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($customer)->get(route('customer.history'));

        $response->assertOk();
        $response->assertSee('Service History');
        $response->assertSee('B 4411 VAR');
        $response->assertSee('Bima Mechanic');
        $response->assertSee('Brake squeaking and oil due');
        $response->assertSee('Replaced oil and front brake pad.');
        $response->assertSee('12.450 km');
        $response->assertSee('14.500 km');
        $response->assertSee('MPX2 Engine Oil');
        $response->assertSee('Synthetic 0.8L');
        $response->assertSee('Front Brake Pad');
        $response->assertSee('Rp 130.000');
        $response->assertSee('Rp 185.000');
        $response->assertSee('Vibration on acceleration');
        $response->assertDontSee('Private other booking');

        $filtered = $this->actingAs($customer)->get(route('customer.history', [
            'motorcycle' => $vario->id,
            'status' => 'completed',
        ]));

        $filtered->assertOk();
        $filtered->assertSee('Brake squeaking and oil due');
        $filtered->assertDontSee('Vibration on acceleration');
    }

    public function test_non_customer_cannot_access_customer_history(): void
    {
        $mechanic = User::create([
            'name' => 'Mechanic User',
            'email' => 'mech-hist@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin-hist@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $this->actingAs($mechanic)->get(route('customer.history'))->assertForbidden();
        $this->actingAs($admin)->get(route('customer.history'))->assertForbidden();
    }

    public function test_customer_active_booking_poll_returns_live_status_and_renders_toast_notifications(): void
    {
        $customer = User::create([
            'name' => 'Status Poll Customer',
            'email' => 'status-poll@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $mechanic = User::create([
            'name' => 'Status Poll Mechanic',
            'email' => 'status-poll-mech@example.com',
            'password' => 'secret123',
            'role' => 'mechanic',
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $customer->id,
            'plate_number' => 'B 7001 POL',
            'brand' => 'Honda',
            'model' => 'Vario 160',
            'year' => 2025,
        ]);

        $booking = Booking::create([
            'motorcycle_id' => $motorcycle->id,
            'mechanic_id' => $mechanic->id,
            'booking_date' => now()->toDateString(),
            'queue_number' => 1,
            'status' => 'confirmed',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard', ['motorcycle' => $motorcycle->id]))
            ->assertOk()
            ->assertSee(route('customer.active-booking.poll', $motorcycle), false);

        $this->actingAs($customer)
            ->getJson(route('customer.active-booking.poll', [
                'motorcycle' => $motorcycle->id,
                'booking_id' => $booking->id,
            ]))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertJsonPath('booking.id', $booking->id)
            ->assertJsonPath('booking.status', 'confirmed')
            ->assertJsonPath('booking.status_label', 'Confirmed')
            ->assertJsonPath('booking.step_index', 1)
            ->assertJsonPath('booking.mechanic_name', 'Status Poll Mechanic');

        $booking->update(['status' => 'in_progress']);

        $this->actingAs($customer)
            ->getJson(route('customer.active-booking.poll', [
                'motorcycle' => $motorcycle->id,
                'booking_id' => $booking->id,
            ]))
            ->assertOk()
            ->assertJsonPath('booking.status', 'in_progress')
            ->assertJsonPath('booking.status_label', 'In Progress')
            ->assertJsonPath('booking.step_index', 2);

        $otherCustomer = User::create([
            'name' => 'Other Status Customer',
            'email' => 'other-status@example.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $otherMotorcycle = Motorcycle::create([
            'user_id' => $otherCustomer->id,
            'plate_number' => 'B 7002 POL',
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2025,
        ]);

        $this->actingAs($customer)
            ->getJson(route('customer.active-booking.poll', $otherMotorcycle))
            ->assertNotFound();

        $this->actingAs($customer)
            ->withSession(['status' => 'Booking confirmed.'])
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('gopit-toast-container', false)
            ->assertSee('toast-container position-fixed top-0 end-0 p-3', false)
            ->assertSee('Booking confirmed.');
    }
}
