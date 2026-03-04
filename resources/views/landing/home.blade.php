@extends('layouts.landing')

@section('title', 'FlowPilot — Manage customers, services, bookings & payments')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-20 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto">
        <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">Manage your business in one place</h1>
        <p class="mt-4 text-lg text-slate-600">FlowPilot helps you manage customers, services, appointments, and payments. Get started in minutes.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            @auth
            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-3 text-base font-medium text-white hover:bg-indigo-700">Go to Dashboard</a>
            @else
            <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-3 text-base font-medium text-white hover:bg-indigo-700">Start free trial</a>
            <a href="{{ route('features') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-6 py-3 text-base font-medium text-slate-700 hover:bg-slate-50">See features</a>
            @endauth
        </div>
    </div>
    <div class="mt-20 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-slate-900">Customers</h3>
            <p class="mt-2 text-sm text-slate-600">Keep all customer details and history in one place.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-slate-900">Services & pricing</h3>
            <p class="mt-2 text-sm text-slate-600">Define services, duration, and pricing easily.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-slate-900">Bookings</h3>
            <p class="mt-2 text-sm text-slate-600">Calendar view and public booking page for your clients.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-slate-900">Payments</h3>
            <p class="mt-2 text-sm text-slate-600">Record payments and track revenue with simple reports.</p>
        </div>
    </div>
</section>
@endsection
