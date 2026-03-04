@extends('layouts.landing')

@section('title', __('Confirm Password') . ' — ' . config('app.name'))

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Confirm password</h1>
            <p class="mt-2 text-slate-600">This is a secure area. Please confirm your password to continue.</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="mt-1 block w-full rounded-lg border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-slate-900 sm:text-sm">
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        {{ __('Confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
