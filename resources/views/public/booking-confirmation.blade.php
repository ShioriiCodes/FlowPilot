@extends('layouts.public')

@section('title', __('Booking confirmation'))

@section('content')
<div class="rounded-xl bg-white shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-6">
        @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
        @endif
        <h1 class="text-xl font-semibold text-slate-800">{{ __('Booking submitted') }}</h1>
        <p class="text-slate-600 mt-1">{{ $business->name }} will confirm your appointment shortly.</p>
        <dl class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">{{ __('Service') }}</dt>
                <dd class="mt-0.5 text-sm text-slate-900">{{ $booking->service->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">{{ __('Date & time') }}</dt>
                <dd class="mt-0.5 text-sm text-slate-900">{{ $booking->scheduled_at->format('l, M j, Y \a\t g:i A') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">{{ __('Name') }}</dt>
                <dd class="mt-0.5 text-sm text-slate-900">{{ $booking->customer->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">{{ __('Email') }}</dt>
                <dd class="mt-0.5 text-sm text-slate-900">{{ $booking->customer->email }}</dd>
            </div>
        </dl>
        <div class="mt-8">
            <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700">
                {{ __('Back to home') }}
            </a>
        </div>
    </div>
</div>
@endsection
