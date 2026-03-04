<?php

use App\Http\Controllers\Api\BookingController as ApiBookingController;
use App\Http\Controllers\Api\CustomerController as ApiCustomerController;
use App\Http\Controllers\Api\PaymentController as ApiPaymentController;
use App\Http\Controllers\Api\ServiceController as ApiServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', function (Request $request) {
    $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (!auth()->attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    $user = auth()->user();
    $token = $user->createToken('mobile')->plainTextToken;
    return response()->json(['token' => $token, 'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email]]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    });
    Route::apiResource('services', ApiServiceController::class)->only(['index', 'show'])->names('api.services');
    Route::apiResource('bookings', ApiBookingController::class)->names('api.bookings');
    Route::apiResource('customers', ApiCustomerController::class)->only(['index', 'show'])->names('api.customers');
    Route::apiResource('payments', ApiPaymentController::class)->only(['index', 'show'])->names('api.payments');
});
