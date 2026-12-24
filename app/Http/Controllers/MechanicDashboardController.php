<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSparepart;
use App\Models\BookingStatusLog;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Sparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MechanicDashboardController extends Controller
{
    private function ensureMechanic(Request $request): void
    {
        abort_unless($request->user()?->isMechanic(), 403);
    }

    public function index(Request $request): View
    {
        $this->ensureMechanic($request);

        $mechanic = $request->user();
        $allowedStatuses = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];
        $statusFilter = $request->string('status')->toString();
        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = 'all';
        }

        $allBookings = Booking::with([
            'motorcycle.user',
            'mechanic',
            'bookingSpareparts.sparepart',
        ])
            ->orderByDesc('booking_date')
            ->orderBy('queue_number')
            ->orderBy('id')
            ->get();

        $bookings = $statusFilter === 'all'
            ? $allBookings
            : $allBookings->where('status', $statusFilter)->values();

        $requestedBookingId = $request->integer('booking');
        $selectedBooking = $requestedBookingId
            ? ($allBookings->firstWhere('id', $requestedBookingId) ?? $bookings->first())
            : $bookings->first();

        $spareparts = Sparepart::orderBy('name')->get();

        $selectedConversation = null;
        if ($selectedBooking?->motorcycle?->user_id) {
            $selectedConversation = Conversation::with([
                'messages' => fn ($query) => $query->with('sender')->orderBy('id'),
            ])
                ->where('customer_id', $selectedBooking->motorcycle->user_id)
                ->where('mechanic_id', $selectedBooking->mechanic_id ?? $mechanic->id)
                ->first();
        }

        $statusCounts = [
            'all' => $allBookings->count(),
            'pending' => $allBookings->where('status', 'pending')->count(),
            'confirmed' => $allBookings->where('status', 'confirmed')->count(),
            'in_progress' => $allBookings->where('status', 'in_progress')->count(),
            'completed' => $allBookings->where('status', 'completed')->count(),
            'cancelled' => $allBookings->where('status', 'cancelled')->count(),
        ];

        $completedTodayCount = $allBookings
            ->where('status', 'completed')
            ->filter(fn (Booking $booking) => $booking->completed_at?->isToday() || $booking->booking_date?->isToday())
            ->count();

        return view('mechanic.dashboard', [
            'mechanic' => $mechanic,
            'bookings' => $bookings,
            'selectedBooking' => $selectedBooking,
            'selectedConversation' => $selectedConversation,
            'spareparts' => $spareparts,
            'statusFilter' => $statusFilter,
            'statusCounts' => $statusCounts,
            'completedTodayCount' => $completedTodayCount,
            'today' => now(),
        ]);
    }

    public function updateBooking(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureMechanic($request);

        $data = $request->validateWithBag('updateBooking', [
            'status' => ['required', Rule::in(['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])],
            'odometer' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'mechanic_notes' => ['nullable', 'string', 'max:2000'],
            'next_service_date' => ['nullable', 'date'],
            'next_service_km' => ['nullable', 'integer', 'min:0', 'max:9999999'],
        ]);

        $previousStatus = $booking->status;
        $newStatus = $data['status'];

        $booking->update([
            'mechanic_id' => $booking->mechanic_id ?? $request->user()->id,
            'status' => $newStatus,
            'odometer' => $data['odometer'] ?? null,
            'mechanic_notes' => isset($data['mechanic_notes']) && trim($data['mechanic_notes']) !== ''
                ? trim($data['mechanic_notes'])
                : null,
            'next_service_date' => $data['next_service_date'] ?? null,
            'next_service_km' => $data['next_service_km'] ?? null,
            'completed_at' => $newStatus === 'completed'
                ? ($booking->completed_at ?? now())
                : null,
        ]);

        if ($previousStatus !== $newStatus) {
            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'changed_by' => $request->user()->id,
                'status' => $newStatus,
            ]);
        }

        return redirect()
            ->route('mechanic.dashboard', ['booking' => $booking->id])
            ->with('status', 'Booking #' . $booking->queue_number . ' updated to ' . ucwords(str_replace('_', ' ', $newStatus)) . '.');
    }

    public function addBookingSparepart(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureMechanic($request);

        $data = $request->validateWithBag('addBookingSparepart', [
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $sparepart = Sparepart::findOrFail($data['sparepart_id']);

        $existing = BookingSparepart::where('booking_id', $booking->id)
            ->where('sparepart_id', $sparepart->id)
            ->first();

        if ($existing) {
            $existing->update([
                'quantity' => $existing->quantity + (int) $data['quantity'],
                'price' => $sparepart->price,
            ]);
        } else {
            BookingSparepart::create([
                'booking_id' => $booking->id,
                'sparepart_id' => $sparepart->id,
                'quantity' => (int) $data['quantity'],
                'price' => $sparepart->price,
            ]);
        }

        return redirect()
            ->route('mechanic.dashboard', ['booking' => $booking->id])
            ->with('status', $sparepart->name . ' added to booking #' . $booking->queue_number . '.');
    }

    public function removeBookingSparepart(Request $request, Booking $booking, BookingSparepart $bookingSparepart): RedirectResponse
    {
        $this->ensureMechanic($request);

        if ($bookingSparepart->booking_id === $booking->id) {
            $bookingSparepart->delete();
        }

        return redirect()
            ->route('mechanic.dashboard', ['booking' => $booking->id])
            ->with('status', 'Sparepart removed from booking #' . $booking->queue_number . '.');
    }

    public function storeSparepart(Request $request): RedirectResponse
    {
        $this->ensureMechanic($request);

        $data = $request->validateWithBag('storeSparepart', [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $sparepart = Sparepart::create([
            'name' => trim($data['name']),
            'price' => (int) $data['price'],
            'description' => isset($data['description']) && trim($data['description']) !== ''
                ? trim($data['description'])
                : null,
        ]);

        return redirect()
            ->route('mechanic.dashboard')
            ->with('status', 'Sparepart "' . $sparepart->name . '" added to catalog.');
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $this->ensureMechanic($request);

        $data = $request->validateWithBag('mechanicMessage', [
            'customer_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],
            'booking_id' => ['nullable', 'integer'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $conversation = Conversation::firstOrCreate([
            'customer_id' => $data['customer_id'],
            'mechanic_id' => $request->user()->id,
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'body' => trim($data['body']),
        ]);

        $params = !empty($data['booking_id']) ? ['booking' => $data['booking_id']] : [];

        return redirect()
            ->route('mechanic.dashboard', $params)
            ->with('status', 'Message sent to customer.');
    }
}
