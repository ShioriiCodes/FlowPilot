@extends('layouts.landing')

@section('title', 'About — FlowPilot')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-slate-900">About FlowPilot</h1>
    <p class="mt-4 text-lg text-slate-600">FlowPilot is a SaaS platform that helps businesses manage customers, services, bookings, and payments in one place. Built with Laravel, Tailwind, and Alpine.js, it is designed to be simple to use and easy to extend.</p>
    <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-6">
        <h2 class="text-lg font-semibold text-slate-900">What we offer</h2>
        <ul class="mt-3 list-disc list-inside space-y-1 text-slate-600">
            <li>Multi-tenant support so each business has its own data</li>
            <li>Role-based access (owner, admin, staff)</li>
            <li>Public booking page so customers can book online</li>
            <li>Calendar view for appointments</li>
            <li>Email and in-app notifications</li>
            <li>REST API for mobile and third-party integrations</li>
        </ul>
    </div>
    <p class="mt-8 text-slate-600">Get in touch or start your free trial today.</p>
    <a href="{{ route('register') }}" class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-6 py-3 text-base font-medium text-white hover:bg-indigo-700">Sign up free</a>
    <div class="mt-12 pt-8 border-t border-slate-200">
        <p class="text-sm text-slate-500">Developed by <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-700 hover:text-indigo-600">Kent Daniel E. Dulman</a> — <a href="mailto:kenzunknowntv@gmail.com" class="text-slate-600 hover:text-indigo-600">kenzunknowntv@gmail.com</a></p>
    </div>
</section>
@endsection
