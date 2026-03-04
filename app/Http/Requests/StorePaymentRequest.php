<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $businessId = auth()->user()?->getBusinessId();
        return [
            'booking_id' => ['nullable', Rule::exists('bookings', 'id')->where('business_id', $businessId)],
            'customer_id' => ['required', Rule::exists('customers', 'id')->where('business_id', $businessId)],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,card,online'],
            'status' => ['required', 'in:pending,completed,failed,refunded'],
            'paid_at' => ['nullable', 'date'],
        ];
    }
}
