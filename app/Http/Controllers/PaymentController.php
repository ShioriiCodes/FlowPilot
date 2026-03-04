<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Http\Requests\StorePaymentRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(): View
    {
        $businessId = auth()->user()->getBusinessId();
        $payments = Payment::where('business_id', $businessId)
            ->with(['booking.service', 'customer'])
            ->orderBy('paid_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(): View
    {
        $businessId = auth()->user()->getBusinessId();
        $customers = Customer::where('business_id', $businessId)->orderBy('name')->get();
        $bookings = Booking::where('business_id', $businessId)
            ->with('customer')
            ->whereIn('status', ['confirmed', 'completed'])
            ->orderBy('scheduled_at', 'desc')
            ->limit(100)
            ->get();

        return view('payments.create', compact('customers', 'bookings'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $data = [
            'business_id' => auth()->user()->getBusinessId(),
            'user_id' => auth()->id(),
            'booking_id' => $request->validated('booking_id'),
            'customer_id' => $request->validated('customer_id'),
            'amount' => $request->validated('amount'),
            'payment_method' => $request->validated('payment_method'),
            'status' => $request->validated('status'),
            'paid_at' => $request->filled('paid_at') ? Carbon::parse($request->validated('paid_at')) : now(),
        ];

        if (empty($data['booking_id'])) {
            $data['booking_id'] = null;
        }

        $payment = Payment::create($data);
        $payment->load('business.owner');
        $payment->business->owner->notify(new \App\Notifications\PaymentRecordedNotification($payment));

        return redirect()->route('payments.index')
            ->with('success', __('Payment recorded successfully.'));
    }
}
