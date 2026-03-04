<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Business;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicBookingController extends Controller
{
    public function show(Business $business): View
    {
        $business->load('services');
        $services = $business->services()->orderBy('name')->get();
        return view('public.booking', compact('business', 'services'));
    }

    public function store(Request $request, Business $business): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', Rule::exists('services', 'id')->where('business_id', $business->id)],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $scheduledAt = \Carbon\Carbon::parse($validated['appointment_date'] . ' ' . $validated['appointment_time']);

        $customer = Customer::firstOrCreate(
            [
                'business_id' => $business->id,
                'email' => $validated['email'],
            ],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'user_id' => $business->owner_id,
            ]
        );
        if (!$customer->wasRecentlyCreated) {
            $customer->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? $customer->phone,
            ]);
        }

        $booking = Booking::create([
            'business_id' => $business->id,
            'user_id' => $business->owner_id,
            'customer_id' => $customer->id,
            'service_id' => $validated['service_id'],
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $business->owner->notify(new \App\Notifications\NewBookingNotification($booking));

        return redirect()->route('public.booking.confirmation', [$business, $booking])
            ->with('success', __('Your booking has been submitted. We will confirm shortly.'));
    }

    public function confirmation(Business $business, Booking $booking): View|RedirectResponse
    {
        if ($booking->business_id !== $business->id) {
            abort(404);
        }
        $booking->load(['service', 'customer']);
        return view('public.booking-confirmation', compact('business', 'booking'));
    }
}
