@extends('layouts.landing')

@section('title', 'Features — FlowPilot')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-slate-900">Features</h1>
    <p class="mt-2 text-slate-600">Everything you need to run your service business.</p>
    <div class="mt-12 space-y-12">
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-slate-900">Customer management</h2>
                <p class="mt-2 text-slate-600">Store contact details, notes, and view booking history per customer. Filter and search with ease.</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-slate-900">Services & appointments</h2>
                <p class="mt-2 text-slate-600">Define services with duration and price. Create and manage bookings with a calendar view. Share a public booking link so clients can book online.</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-slate-900">Payments & reporting</h2>
                <p class="mt-2 text-slate-600">Record payments (cash, card, online). Track revenue with dashboard charts and monthly summaries.</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-slate-900">Multi-business & roles</h2>
                <p class="mt-2 text-slate-600">Run multiple businesses from one platform. Assign owner, admin, or staff roles to control who can manage what.</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-slate-900">Notifications</h2>
                <p class="mt-2 text-slate-600">Get notified when a new booking is created, a payment is recorded, or an upcoming appointment is due. Delivered in-app and by email.</p>
            </div>
        </div>
    </div>
</section>
@endsection
