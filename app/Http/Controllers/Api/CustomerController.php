<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $businessId = $request->user()->getBusinessId();
        $customers = Customer::where('business_id', $businessId)
            ->orderBy('name')
            ->paginate(15);
        return response()->json($customers);
    }

    public function show(Request $request, Customer $customer): JsonResponse
    {
        if ($customer->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json(['data' => $customer]);
    }
}
