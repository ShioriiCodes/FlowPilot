@extends('layouts.public')

@section('title', __('Book an appointment') . ' — ' . $business->name)

@section('content')
<div class="rounded-xl bg-white shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
        <h1 class="text-xl font-semibold text-slate-800">{{ __('Book an appointment') }}</h1>
        <p class="text-sm text-slate-600 mt-0.5">{{ $business->name }}</p>
    </div>
    <form method="post" action="{{ route('public.booking.store', $business) }}" class="p-6 space-y-6">
        @csrf

        @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div>
            <label for="service_id" class="block text-sm font-medium text-slate-700">{{ __('Service') }}</label>
            <select id="service_id" name="service_id" required
                    class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">{{ __('Select a service') }}</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                    {{ $service->name }} — {{ number_format($service->price, 2) }} ({{ $service->duration_minutes ?? '—' }} min)
                </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="appointment_date" class="block text-sm font-medium text-slate-700">{{ __('Date') }}</label>
                <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date') }}" required min="{{ date('Y-m-d') }}"
                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="appointment_time" class="block text-sm font-medium text-slate-700">{{ __('Time') }}</label>
                <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time') }}" required
                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
        </div>

        <div class="border-t border-slate-200 pt-6">
            <h2 class="text-sm font-medium text-slate-700 mb-3">{{ __('Your details') }}</h2>
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">{{ __('Name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="255"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">{{ __('Email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">{{ __('Phone') }}</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="50"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700">{{ __('Notes (optional)') }}</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="5000"
                              class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50">
                {{ __('Cancel') }}
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ __('Submit booking') }}
            </button>
        </div>
    </form>
</div>
@endsection
