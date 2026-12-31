<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Motorcycle;
use Illuminate\Http\JsonResponse;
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

        $recentCompletedBookings = $selectedMotorcycle
            ? $bookings
                ->where('motorcycle_id', $selectedMotorcycle->id)
                ->where('status', 'completed')
                ->take(3)
                ->values()
            : collect();

        $activeBooking = $selectedMotorcycle
            ? $bookings->first(fn (Booking $booking) => $booking->motorcycle_id === $selectedMotorcycle->id
                && in_array($booking->status, ['pending', 'confirmed', 'in_progress'], true))
            : null;

        return view('customer.dashboard', [
            'customer' => $customer,
            'motorcycles' => $motorcycles,
            'selectedMotorcycle' => $selectedMotorcycle,
            'bookings' => $bookings,
            'recentCompletedBookings' => $recentCompletedBookings,
            'activeBooking' => $activeBooking,
            'today' => now(),
        ]);
    }

    public function activeService(Request $request): View
    {
        $this->ensureCustomer($request);

        $customer = $request->user();
        $motorcycles = $customer->motorcycles()
            ->orderBy('id')
            ->get();

        $requestedMotorcycleId = $request->integer('motorcycle');
        $selectedMotorcycle = $requestedMotorcycleId
            ? ($motorcycles->firstWhere('id', $requestedMotorcycleId) ?? $motorcycles->first())
            : $motorcycles->first();

        $activeBooking = $selectedMotorcycle
            ? Booking::with(['motorcycle', 'mechanic', 'bookingSpareparts.sparepart'])
                ->where('motorcycle_id', $selectedMotorcycle->id)
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->first()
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

        return view('customer.active-service', [
            'customer' => $customer,
            'motorcycles' => $motorcycles,
            'selectedMotorcycle' => $selectedMotorcycle,
            'activeBooking' => $activeBooking,
            'activeConversation' => $activeConversation,
            'today' => now(),
        ]);
    }

    public function history(Request $request): View
    {
        $this->ensureCustomer($request);

        $customer = $request->user();
        $motorcycles = $customer->motorcycles()
            ->orderBy('id')
            ->get();

        $allowedStatuses = ['pending', 'confirmed', 'in_progress', 'completed'];
        $statusFilter = $request->string('status')->toString();
        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = 'all';
        }

        $requestedMotorcycleId = $request->integer('motorcycle');
        $selectedMotorcycle = $requestedMotorcycleId
            ? $motorcycles->firstWhere('id', $requestedMotorcycleId)
            : null;

        $allBookings = Booking::with([
            'motorcycle',
            'mechanic',
            'bookingSpareparts.sparepart',
            'statusLogs.changedBy',
        ])
            ->whereIn('motorcycle_id', $motorcycles->pluck('id'))
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->get();

        $motorcycleScopedBookings = $selectedMotorcycle
            ? $allBookings->where('motorcycle_id', $selectedMotorcycle->id)->values()
            : $allBookings;

        $bookings = $statusFilter === 'all'
            ? $motorcycleScopedBookings
            : $motorcycleScopedBookings->where('status', $statusFilter)->values();

        $statusCounts = [
            'all' => $motorcycleScopedBookings->count(),
            'pending' => $motorcycleScopedBookings->where('status', 'pending')->count(),
            'confirmed' => $motorcycleScopedBookings->where('status', 'confirmed')->count(),
            'in_progress' => $motorcycleScopedBookings->where('status', 'in_progress')->count(),
            'completed' => $motorcycleScopedBookings->where('status', 'completed')->count(),
        ];

        $totalPartsCost = $bookings->sum(
            fn (Booking $booking) => $booking->bookingSpareparts->sum(
                fn ($item) => $item->quantity * $item->price
            )
        );

        return view('customer.history', [
            'customer' => $customer,
            'motorcycles' => $motorcycles,
            'selectedMotorcycle' => $selectedMotorcycle,
            'bookings' => $bookings,
            'statusFilter' => $statusFilter,
            'statusCounts' => $statusCounts,
            'totalPartsCost' => $totalPartsCost,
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
            'booking_time' => ['required', Rule::in(['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'])],
            'complaint' => ['nullable', 'string', 'max:1000'],
        ]);

        $nextQueue = (Booking::whereDate('booking_date', $data['booking_date'])->max('queue_number') ?? 0) + 1;

        $booking = Booking::create([
            'motorcycle_id' => $data['motorcycle_id'],
            'booking_date' => $data['booking_date'],
            'booking_time' => $data['booking_time'],
            'queue_number' => $nextQueue,
            'complaint' => $data['complaint'] ? trim($data['complaint']) : null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.dashboard', ['motorcycle' => $booking->motorcycle_id])
            ->with('status', 'Service slot booked for ' . $booking->booking_date->format('d M Y') . ' at ' . substr($booking->booking_time, 0, 5) . ' (Queue #' . $booking->queue_number . ').');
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
            ->route('customer.active-service', $params)
            ->with('status', 'Message sent to mechanic.');
    }

    public function pollMessages(Request $request, Motorcycle $motorcycle): JsonResponse
    {
        $this->ensureCustomer($request);

        abort_unless($motorcycle->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'after_id' => ['nullable', 'integer', 'min:0'],
        ]);

        $activeBooking = Booking::where('motorcycle_id', $motorcycle->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->first();

        $conversation = $activeBooking?->mechanic_id
            ? Conversation::where('customer_id', $request->user()->id)
                ->where('mechanic_id', $activeBooking->mechanic_id)
                ->first()
            : null;

        $messages = $conversation
            ? $conversation->messages()
                ->with('sender')
                ->where('messages.id', '>', $data['after_id'] ?? 0)
                ->orderBy('messages.id')
                ->get()
                ->map(fn (Message $message) => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender?->name ?? 'Mechanic',
                    'body' => $message->body,
                    'sent_at' => $message->created_at?->timezone('Asia/Jakarta')->format('d M, H:i') . ' WIB',
                    'sent_at_iso' => $message->created_at?->timezone('Asia/Jakarta')->toIso8601String(),
                ])
                : collect();

        return response()->json(['messages' => $messages])
            ->header('Cache-Control', 'no-store');
    }

    public function pollActiveBooking(Request $request, Motorcycle $motorcycle): JsonResponse
    {
        $this->ensureCustomer($request);

        abort_unless($motorcycle->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'booking_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $booking = null;
        if (!empty($data['booking_id'])) {
            $booking = Booking::with('mechanic')
                ->where('id', $data['booking_id'])
                ->where('motorcycle_id', $motorcycle->id)
                ->first();
        }

        if (!$booking) {
            $booking = Booking::with('mechanic')
                ->where('motorcycle_id', $motorcycle->id)
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->first();
        }

        $stepIndex = match ($booking?->status) {
            'pending' => 0,
            'confirmed' => 1,
            'in_progress' => 2,
            'completed' => 3,
            default => -1,
        };

        return response()->json([
            'booking' => $booking ? [
                'id' => $booking->id,
                'queue_number' => $booking->queue_number,
                'status' => $booking->status,
                'status_label' => ucwords(str_replace('_', ' ', $booking->status)),
                'step_index' => $stepIndex,
                'mechanic_id' => $booking->mechanic_id,
                'mechanic_name' => $booking->mechanic?->name,
            ] : null,
        ])->header('Cache-Control', 'no-store');
    }
}
