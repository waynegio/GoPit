<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Motorcycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    private function ensureCustomer(Request $request): void
    {
        abort_unless($request->user()?->isCustomer(), 403);
    }

    public function index(Request $request): View
    {
        $this->ensureCustomer($request);

        $customer = $request->user();

        $motorcycles = $customer->motorcycles()
            ->with('latestCompletedBooking')
            ->orderBy('id')
            ->get();

        $requestedMotorcycleId = $request->integer('motorcycle');
        $selectedMotorcycle = $requestedMotorcycleId
            ? ($motorcycles->firstWhere('id', $requestedMotorcycleId) ?? $motorcycles->first())
            : $motorcycles->first();

        $bookings = Booking::with(['motorcycle', 'mechanic', 'bookingSpareparts.sparepart'])
            ->whereIn('motorcycle_id', $motorcycles->pluck('id'))
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->get();

        $activeBooking = $selectedMotorcycle
            ? $bookings
                ->where('motorcycle_id', $selectedMotorcycle->id)
                ->first(fn (Booking $booking) => in_array($booking->status, ['pending', 'confirmed', 'in_progress'], true))
            : null;

        $activeConversation = null;
        if ($activeBooking?->mechanic_id) {
            $activeConversation = Conversation::with([
                'mechanic',
                'messages' => fn ($query) => $query->with('sender')->orderBy('id'),
            ])
                ->where('customer_id', $customer->id)
                ->where('mechanic_id', $activeBooking->mechanic_id)
                ->first();
        }

        $recentCompletedBookings = $selectedMotorcycle
            ? $bookings
                ->where('motorcycle_id', $selectedMotorcycle->id)
                ->where('status', 'completed')
                ->take(3)
                ->values()
            : collect();

        return view('customer.dashboard', [
            'customer' => $customer,
            'motorcycles' => $motorcycles,
            'selectedMotorcycle' => $selectedMotorcycle,
            'bookings' => $bookings,
            'activeBooking' => $activeBooking,
            'activeConversation' => $activeConversation,
            'recentCompletedBookings' => $recentCompletedBookings,
            'today' => now(),
        ]);
    }

    public function storeMotorcycle(Request $request): RedirectResponse
    {
        $this->ensureCustomer($request);

        $data = $request->validateWithBag('addMotorcycle', [
            'plate_number' => ['required', 'string', 'max:20', 'unique:motorcycles,plate_number'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        $motorcycle = Motorcycle::create([
            'user_id' => $request->user()->id,
            'plate_number' => strtoupper(trim($data['plate_number'])),
            'brand' => trim($data['brand']),
            'model' => trim($data['model']),
            'year' => $data['year'] ?? null,
        ]);

        return redirect()
            ->route('customer.dashboard', ['motorcycle' => $motorcycle->id])
            ->with('status', 'Motorcycle added to your garage.');
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $this->ensureCustomer($request);

        $customer = $request->user();

        $data = $request->validateWithBag('bookService', [
            'motorcycle_id' => [
                'required',
                Rule::exists('motorcycles', 'id')->where('user_id', $customer->id),
            ],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'complaint' => ['nullable', 'string', 'max:1000'],
        ]);

        $nextQueue = (Booking::whereDate('booking_date', $data['booking_date'])->max('queue_number') ?? 0) + 1;

        $booking = Booking::create([
            'motorcycle_id' => $data['motorcycle_id'],
            'booking_date' => $data['booking_date'],
            'queue_number' => $nextQueue,
            'complaint' => $data['complaint'] ? trim($data['complaint']) : null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.dashboard', ['motorcycle' => $booking->motorcycle_id])
            ->with('status', 'Service slot booked for ' . $booking->booking_date->format('d M Y') . ' (Queue #' . $booking->queue_number . ').');
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $this->ensureCustomer($request);

        $customer = $request->user();

        $data = $request->validateWithBag('chatMessage', [
            'mechanic_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'mechanic'),
            ],
            'motorcycle_id' => ['nullable', 'integer'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $conversation = Conversation::firstOrCreate([
            'customer_id' => $customer->id,
            'mechanic_id' => $data['mechanic_id'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $customer->id,
            'body' => trim($data['body']),
        ]);

        $params = !empty($data['motorcycle_id']) ? ['motorcycle' => $data['motorcycle_id']] : [];

        return redirect()
            ->route('customer.dashboard', $params)
            ->with('status', 'Message sent to mechanic.')
            ->with('openChatModal', true);
    }
}
