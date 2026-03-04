@extends('layouts.landing')

@section('title', __('Verify Email') . ' — ' . config('app.name'))

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Verify your email</h1>
            <p class="mt-2 text-slate-600">Thanks for signing up! Click the link we emailed you to verify your address.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            @if (session('status') == 'verification-link-sent')
                <p class="mb-6 text-sm font-medium text-emerald-600">
                    {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                </p>
            @endif

            <div class="flex flex-col sm:flex-row gap-4">
                <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        {{ __('Resend Verification Email') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
