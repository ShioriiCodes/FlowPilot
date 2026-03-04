<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('payments.index') }}" class="text-slate-400 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <h1 class="text-xl font-semibold text-slate-800">Record Payment</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($customers->isEmpty())
                <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    Add at least one <a href="{{ route('customers.create') }}" class="font-medium underline">customer</a> before recording a payment.
                </div>
            @else
                <form action="{{ route('payments.store') }}" method="post" class="space-y-5" x-data="{ bookingId: '{{ old('booking_id') }}' }">
                    @csrf

                    <div>
                        <x-input-label for="booking_id" :value="__('Booking (optional)')" class="text-slate-700" />
                        <select id="booking_id" name="booking_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" x-model="bookingId">
                            <option value="">No booking</option>
                            @foreach($bookings as $b)
                                <option value="{{ $b->id }}" {{ old('booking_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->scheduled_at->format('M j, Y g:i A') }} — {{ $b->customer->name }} — {{ $b->service->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('booking_id')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="customer_id" :value="__('Customer')" class="text-slate-700" />
                        <select id="customer_id" name="customer_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select customer</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('customer_id')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="amount" :value="__('Amount ($)')" class="text-slate-700" />
                        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('amount')" required />
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="payment_method" :value="__('Payment method')" class="text-slate-700" />
                        <select id="payment_method" name="payment_method" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                            <option value="online" {{ old('payment_method') === 'online' ? 'selected' : '' }}>Online</option>
                        </select>
                        <x-input-error :messages="$errors->get('payment_method')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-slate-700" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="failed" {{ old('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="refunded" {{ old('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="paid_at" :value="__('Paid at (optional)')" class="text-slate-700" />
                        <x-text-input id="paid_at" name="paid_at" type="datetime-local" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('paid_at', now()->format('Y-m-d\TH:i'))" />
                        <x-input-error :messages="$errors->get('paid_at')" class="mt-1" />
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Record Payment
                        </button>
                        <a href="{{ route('payments.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                            Cancel
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-dashboard-layout>
