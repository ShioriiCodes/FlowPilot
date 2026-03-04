<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('bookings.index') }}" class="text-slate-400 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <h1 class="text-xl font-semibold text-slate-800">New Booking</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($customers->isEmpty() || $services->isEmpty())
                <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    @if ($customers->isEmpty())
                        <p>Add at least one <a href="{{ route('customers.create') }}" class="font-medium underline">customer</a> before creating a booking.</p>
                    @endif
                    @if ($services->isEmpty())
                        <p class="mt-1">Add at least one <a href="{{ route('services.create') }}" class="font-medium underline">service</a> before creating a booking.</p>
                    @endif
                </div>
            @else
                <form action="{{ route('bookings.store') }}" method="post" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="customer_id" :value="__('Customer')" class="text-slate-700" />
                        <select id="customer_id" name="customer_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select customer</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->email }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('customer_id')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="service_id" :value="__('Service')" class="text-slate-700" />
                        <select id="service_id" name="service_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select service</option>
                            @foreach($services as $s)
                                <option value="{{ $s->id }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>{{ $s->name }} — ${{ number_format($s->price, 2) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('service_id')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="appointment_date" :value="__('Date')" class="text-slate-700" />
                            <x-text-input id="appointment_date" name="appointment_date" type="date" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('appointment_date')" required />
                            <x-input-error :messages="$errors->get('appointment_date')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="appointment_time" :value="__('Time')" class="text-slate-700" />
                            <x-text-input id="appointment_time" name="appointment_time" type="time" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('appointment_time')" required />
                            <x-input-error :messages="$errors->get('appointment_time')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-slate-700" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ old('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" class="text-slate-700" />
                        <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Create Booking
                        </button>
                        <a href="{{ route('bookings.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                            Cancel
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-dashboard-layout>
