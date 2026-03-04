<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $businessId = $request->user()->getBusinessId();
        $services = Service::where('business_id', $businessId)
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'price', 'duration_minutes', 'created_at']);
        return response()->json(['data' => $services]);
    }

    public function show(Request $request, Service $service): JsonResponse
    {
        if ($service->business_id !== $request->user()->getBusinessId()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json(['data' => $service]);
    }
}
