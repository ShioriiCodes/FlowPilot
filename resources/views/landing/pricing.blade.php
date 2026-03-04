@extends('layouts.landing')

@section('title', 'Pricing — FlowPilot')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-slate-900">Pricing</h1>
    <p class="mt-2 text-slate-600">Simple, transparent pricing for your business.</p>
    <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">
        <div class="rounded-2xl border-2 border-slate-200 bg-white p-8 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Starter</h2>
            <p class="mt-2 text-slate-600">For solo practitioners and small teams.</p>
            <p class="mt-4 text-3xl font-bold text-slate-900">Free <span class="text-base font-normal text-slate-500">to get started</span></p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                <li>1 business</li>
                <li>Unlimited customers & services</li>
                <li>Bookings & calendar</li>
                <li>Payment tracking</li>
                <li>Public booking page</li>
            </ul>
            <a href="{{ route('register') }}" class="mt-6 inline-block w-full rounded-lg bg-indigo-600 px-4 py-3 text-center font-medium text-white hover:bg-indigo-700">Get started</a>
        </div>
        <div class="rounded-2xl border-2 border-indigo-600 bg-white p-8 shadow-sm relative">
            <span class="absolute -top-3 left-6 rounded-full bg-indigo-600 px-3 py-0.5 text-xs font-medium text-white">Popular</span>
            <h2 class="text-xl font-semibold text-slate-900">Pro</h2>
            <p class="mt-2 text-slate-600">For growing businesses that need more.</p>
            <p class="mt-4 text-3xl font-bold text-slate-900">Coming soon</p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                <li>Everything in Starter</li>
                <li>Multiple staff roles</li>
                <li>API access for mobile apps</li>
                <li>Priority support</li>
            </ul>
            <button disabled class="mt-6 w-full rounded-lg border border-slate-300 bg-slate-100 px-4 py-3 text-center font-medium text-slate-400 cursor-not-allowed">Coming soon</button>
        </div>
    </div>
</section>
@endsection
