<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $bookingCountsByStatus = Booking::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = [
            'pending' => (int) ($bookingCountsByStatus['pending'] ?? 0),
            'confirmed' => (int) ($bookingCountsByStatus['confirmed'] ?? 0),
            'in_progress' => (int) ($bookingCountsByStatus['in_progress'] ?? 0),
            'completed' => (int) ($bookingCountsByStatus['completed'] ?? 0),
        ];

        $todayBookingCount = Booking::whereDate('booking_date', now('Asia/Jakarta')->toDateString())->count();

        $recentBookings = Booking::with(['motorcycle.user', 'mechanic'])
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $mechanicsPreview = User::where('role', 'mechanic')
            ->withCount('assignedBookings')
            ->orderByDesc('assigned_bookings_count')
            ->orderBy('name')
            ->take(5)
            ->get();

        $sparepartsPreview = Sparepart::withCount('bookingSpareparts')
            ->orderByDesc('booking_spareparts_count')
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'mechanicCount' => User::where('role', 'mechanic')->count(),
            'sparepartCount' => Sparepart::count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'bookingCount' => Booking::count(),
            'todayBookingCount' => $todayBookingCount,
            'statusCounts' => $statusCounts,
            'recentBookings' => $recentBookings,
            'mechanicsPreview' => $mechanicsPreview,
            'sparepartsPreview' => $sparepartsPreview,
            'today' => now(),
        ]);
    }

    public function mechanics(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.mechanics', [
            'mechanics' => User::where('role', 'mechanic')
                ->withCount('assignedBookings')
                ->orderBy('name')
                ->get(),
            'today' => now(),
        ]);
    }

    public function spareparts(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.spareparts', [
            'spareparts' => Sparepart::withCount('bookingSpareparts')
                ->orderBy('name')
                ->get(),
            'today' => now(),
        ]);
    }

    public function customers(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.customers', [
            'customers' => User::where('role', 'customer')
                ->withCount('motorcycles')
                ->orderBy('name')
                ->get(),
            'today' => now(),
        ]);
    }

    public function bookingHistory(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.bookings', [
            'bookings' => Booking::with([
                'motorcycle.user',
                'mechanic',
            ])
                ->orderByDesc('booking_date')
                ->orderByDesc('id')
                ->get(),
            'today' => now(),
        ]);
    }

    public function storeMechanic(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $data = $request->validateWithBag('storeMechanic', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $mechanic = User::create([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'phone' => isset($data['phone']) && trim($data['phone']) !== ''
                ? trim($data['phone'])
                : null,
            'password' => $data['password'],
            'role' => 'mechanic',
        ]);

        return redirect()
            ->route('admin.mechanics.index')
            ->with('status', 'Mechanic account "' . $mechanic->name . '" created.');
    }

    public function updateMechanic(Request $request, User $mechanic): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_unless($mechanic->isMechanic(), 404);

        $data = $request->validateWithBag('updateMechanic', [
            'edit_mechanic_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($mechanic->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'phone' => isset($data['phone']) && trim($data['phone']) !== ''
                ? trim($data['phone'])
                : null,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $mechanic->update($payload);

        return redirect()
            ->route('admin.mechanics.index')
            ->with('status', 'Mechanic account "' . $mechanic->name . '" updated.');
    }

    public function destroyMechanic(Request $request, User $mechanic): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_unless($mechanic->isMechanic(), 404);

        $name = $mechanic->name;
        $mechanic->delete();

        return redirect()
            ->route('admin.mechanics.index')
            ->with('status', 'Mechanic account "' . $name . '" deleted.');
    }

    public function storeSparepart(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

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
            ->route('admin.spareparts.index')
            ->with('status', 'Sparepart "' . $sparepart->name . '" added to catalog.');
    }

    public function updateSparepart(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $this->ensureAdmin($request);

        $data = $request->validateWithBag('updateSparepart', [
            'edit_sparepart_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $sparepart->update([
            'name' => trim($data['name']),
            'price' => (int) $data['price'],
            'description' => isset($data['description']) && trim($data['description']) !== ''
                ? trim($data['description'])
                : null,
        ]);

        return redirect()
            ->route('admin.spareparts.index')
            ->with('status', 'Sparepart "' . $sparepart->name . '" updated.');
    }

    public function destroySparepart(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $this->ensureAdmin($request);

        if ($sparepart->bookingSpareparts()->exists()) {
            return redirect()
                ->route('admin.spareparts.index')
                ->withErrors([
                    'deleteSparepart' => 'This sparepart is attached to a booking and cannot be deleted.',
                ]);
        }

        $name = $sparepart->name;
        $sparepart->delete();

        return redirect()
            ->route('admin.spareparts.index')
            ->with('status', 'Sparepart "' . $name . '" deleted.');
    }
}
