@extends('layouts.landing')

@section('title', __('Forgot your password?') . ' — ' . config('app.name'))

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Reset your password</h1>
            <p class="mt-2 text-slate-600">Enter your email and we'll send you a link to choose a new password.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <x-auth-session-status class="mb-4 text-sm text-emerald-600" :status="session('status')" />

            @if($errors->has('email'))
                @php $emailError = $errors->first('email'); $isThrottle = str_contains(strtolower($emailError), 'wait') || str_contains(strtolower($emailError), 'retry'); @endphp
                @if($isThrottle)
                    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                        <p class="font-medium">Too many reset requests</p>
                        <p class="mt-1 text-amber-700">Please wait about one minute, then try again. This helps prevent abuse.</p>
                    </div>
                @endif
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="mt-1 block w-full rounded-lg border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-slate-900 sm:text-sm">
                    @error('email')
                        @if(!str_contains(strtolower($message), 'wait') && !str_contains(strtolower($message), 'retry'))
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        {{ __('Email Password Reset Link') }}
                    </button>
                </div>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Back to log in</a>
            </p>
        </div>
    </div>
</section>
@endsection
