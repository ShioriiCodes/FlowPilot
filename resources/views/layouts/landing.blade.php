<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('FlowPilot_Logo_2026.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('FlowPilot_Logo_2026.png') }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 bg-white">
    <nav x-data="{ mobileMenuOpen: false }" class="border-b border-slate-200 bg-white/95 backdrop-blur sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-slate-800 shrink-0">
                    <x-application-logo class="h-6 sm:h-7 md:h-8 w-auto" />
                    <span class="hidden sm:inline">FlowPilot</span>
                </a>

                {{-- Desktop nav links --}}
                <div class="hidden md:flex md:items-center md:gap-6">
                    <a href="{{ route('features') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Features</a>
                    <a href="{{ route('pricing') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Pricing</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">About</a>
                    @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Log in</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Register</a>
                    @endauth
                </div>

                {{-- Mobile menu button --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="md:hidden p-2 -mr-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="mobile-nav">
                    <span class="sr-only">Open menu</span>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen" x-cloak style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Mobile nav panel --}}
            <div id="mobile-nav"
                 x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 x-cloak
                 class="md:hidden border-t border-slate-200"
                 style="display: none;">
                <div class="py-3 space-y-0.5">
                    <a href="{{ route('features') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg">Features</a>
                    <a href="{{ route('pricing') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg">Pricing</a>
                    <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg">About</a>
                    @auth
                    <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg">Log in</a>
                    <a href="{{ route('register') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg mx-3">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <footer class="border-t border-slate-200 bg-slate-50 mt-24">
        <div class="max-w-6xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-sm text-slate-500">&copy; {{ date('Y') }} FlowPilot. All rights reserved.</span>
                <div class="flex gap-6">
                    <a href="{{ route('features') }}" class="text-sm text-slate-500 hover:text-slate-700">Features</a>
                    <a href="{{ route('pricing') }}" class="text-sm text-slate-500 hover:text-slate-700">Pricing</a>
                    <a href="{{ route('about') }}" class="text-sm text-slate-500 hover:text-slate-700">About</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
