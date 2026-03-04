<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $businessId = $request->user()->getBusinessId();
        $payments = Payment::where('business_id', $businessId)
            ->with(['customer:id,name,email', 'booking:id,scheduled_at'])
            ->orderBy('paid_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return response()->json($payments);
    }

    public function show(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $payment->load(['customer', 'booking.service']);
        return response()->json(['data' => $payment]);
    }
}
