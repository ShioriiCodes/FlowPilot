<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('bookings.index') }}" class="text-slate-400 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <h1 class="text-xl font-semibold text-slate-800">Edit Booking</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ route('bookings.update', $booking) }}" method="post" class="space-y-5">
                @csrf
                @method('patch')

                <div>
                    <x-input-label for="customer_id" :value="__('Customer')" class="text-slate-700" />
                    <select id="customer_id" name="customer_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id', $booking->customer_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->email }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('customer_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="service_id" :value="__('Service')" class="text-slate-700" />
                    <select id="service_id" name="service_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ old('service_id', $booking->service_id) == $s->id ? 'selected' : '' }}>{{ $s->name }} — ${{ number_format($s->price, 2) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('service_id')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="appointment_date" :value="__('Date')" class="text-slate-700" />
                        <x-text-input id="appointment_date" name="appointment_date" type="date" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('appointment_date', $booking->scheduled_at->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('appointment_date')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="appointment_time" :value="__('Time')" class="text-slate-700" />
                        <x-text-input id="appointment_time" name="appointment_time" type="time" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('appointment_time', $booking->scheduled_at->format('H:i'))" required />
                        <x-input-error :messages="$errors->get('appointment_time')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <x-input-label for="status" :value="__('Status')" class="text-slate-700" />
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="pending" {{ old('status', $booking->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ old('status', $booking->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ old('status', $booking->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $booking->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" class="text-slate-700" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $booking->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Update Booking
                    </button>
                    <a href="{{ route('bookings.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
