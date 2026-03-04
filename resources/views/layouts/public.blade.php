<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('FlowPilot_Logo_2026.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('FlowPilot_Logo_2026.png') }}">
    <title>@yield('title', 'Book') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased bg-slate-50">
    <div class="min-h-screen">
        <header class="bg-white border-b border-slate-200 shadow-sm">
            <div class="max-w-4xl mx-auto px-4 py-4 sm:px-6">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-slate-700 hover:text-slate-900">
                    <x-application-logo class="h-6 sm:h-7 md:h-8 w-auto" />
                    <span class="font-semibold">{{ config('app.name') }}</span>
                </a>
            </div>
        </header>
        <main class="max-w-4xl mx-auto px-4 py-8 sm:px-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
