<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(): View
    {
        $businessId = auth()->user()->getBusinessId();
        $bookings = Booking::where('business_id', $businessId)
            ->with(['customer', 'service'])
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create(): View
    {
        if (!auth()->user()->canModifyBookings()) {
            abort(403, __('You do not have permission to create bookings.'));
        }
        $businessId = auth()->user()->getBusinessId();
        $customers = Customer::where('business_id', $businessId)->orderBy('name')->get();
        $services = Service::where('business_id', $businessId)->orderBy('name')->get();

        return view('bookings.create', compact('customers', 'services'));
    }

    /**
     * Store a newly created booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        if (!auth()->user()->canModifyBookings()) {
            abort(403, __('You do not have permission to create bookings.'));
        }
        $scheduledAt = Carbon::parse($request->validated('appointment_date') . ' ' . $request->validated('appointment_time'));

        $booking = Booking::create([
            'business_id' => auth()->user()->getBusinessId(),
            'user_id' => auth()->id(),
            'customer_id' => $request->validated('customer_id'),
            'service_id' => $request->validated('service_id'),
            'scheduled_at' => $scheduledAt,
            'status' => $request->validated('status'),
            'notes' => $request->validated('notes'),
        ]);
        $booking->load('business.owner');
        $booking->business->owner->notify(new \App\Notifications\NewBookingNotification($booking));

        return redirect()->route('bookings.index')
            ->with('success', __('Booking created successfully.'));
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking): View|RedirectResponse
    {
        if ($booking->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }
        if (!auth()->user()->canModifyBookings()) {
            abort(403, __('You do not have permission to edit bookings.'));
        }
        $booking->load(['customer', 'service']);
        $businessId = auth()->user()->getBusinessId();
        $customers = Customer::where('business_id', $businessId)->orderBy('name')->get();
        $services = Service::where('business_id', $businessId)->orderBy('name')->get();

        return view('bookings.edit', compact('booking', 'customers', 'services'));
    }

    /**
     * Update the specified booking.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }
        if (!auth()->user()->canModifyBookings()) {
            abort(403, __('You do not have permission to update bookings.'));
        }
        $scheduledAt = Carbon::parse($request->validated('appointment_date') . ' ' . $request->validated('appointment_time'));

        $booking->update([
            'customer_id' => $request->validated('customer_id'),
            'service_id' => $request->validated('service_id'),
            'scheduled_at' => $scheduledAt,
            'status' => $request->validated('status'),
            'notes' => $request->validated('notes'),
        ]);

        return redirect()->route('bookings.index')
            ->with('success', __('Booking updated successfully.'));
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        if ($booking->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }
        if (!auth()->user()->canModifyBookings()) {
            abort(403, __('You do not have permission to delete bookings.'));
        }
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', __('Booking deleted successfully.'));
    }

    /**
     * Return bookings as calendar events (JSON) for FullCalendar.
     */
    public function calendarEvents(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse
    {
        $businessId = auth()->user()->getBusinessId();
        $bookings = Booking::where('business_id', $businessId)
            ->with(['customer', 'service'])
            ->get();

        $events = $bookings->map(function (Booking $booking) {
            $end = $booking->scheduled_at->copy()->addMinutes($booking->service->duration_minutes ?? 60);
            return [
                'id' => $booking->id,
                'title' => $booking->customer->name . ' — ' . $booking->service->name,
                'start' => $booking->scheduled_at->toIso8601String(),
                'end' => $end->toIso8601String(),
                'url' => auth()->user()->canModifyBookings() ? route('bookings.edit', $booking) : null,
                'extendedProps' => [
                    'status' => $booking->status,
                ],
            ];
        });

        return response()->json($events->values());
    }
}
