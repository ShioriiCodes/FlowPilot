<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $businessId = $request->user()->getBusinessId();
        $bookings = Booking::where('business_id', $businessId)
            ->with(['customer:id,name,email,phone', 'service:id,name,price,duration_minutes'])
            ->orderBy('scheduled_at', 'desc')
            ->paginate(15);
        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->getBusinessId();
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id' => ['required', 'exists:services,id'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['nullable', 'in:pending,confirmed,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $customer = \App\Models\Customer::where('id', $validated['customer_id'])->where('business_id', $businessId)->firstOrFail();
        $service = \App\Models\Service::where('id', $validated['service_id'])->where('business_id', $businessId)->firstOrFail();
        $booking = Booking::create([
            'business_id' => $businessId,
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'scheduled_at' => $validated['scheduled_at'],
            'status' => $validated['status'] ?? 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);
        $booking->load(['customer', 'service']);
        return response()->json(['data' => $booking], 201);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $booking->load(['customer', 'service']);
        return response()->json(['data' => $booking]);
    }

    public function update(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'customer_id' => ['sometimes', 'exists:customers,id'],
            'service_id' => ['sometimes', 'exists:services,id'],
            'scheduled_at' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:pending,confirmed,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $booking->update($validated);
        $booking->load(['customer', 'service']);
        return response()->json(['data' => $booking]);
    }

    public function destroy(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $booking->delete();
        return response()->json(null, 204);
    }
}
