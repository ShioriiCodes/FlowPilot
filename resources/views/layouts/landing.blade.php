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
                    <a href="{{ route('home') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('home') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">Home</a>
                    <a href="{{ route('features') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('features') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">Features</a>
                    <a href="{{ route('pricing') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('pricing') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">Pricing</a>
                    <a href="{{ route('about') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('about') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">About</a>
                    @auth
                    <a href="{{ route('dashboard') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-indigo-600 hover:text-indigo-700' }}">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" class="relative pb-1 text-sm font-medium {{ request()->routeIs('login') ? 'text-indigo-600 font-semibold border-b-2 border-indigo-600' : 'text-slate-600 hover:text-slate-900' }}">Log in</a>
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
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Home</a>
                    <a href="{{ route('features') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('features') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Features</a>
                    <a href="{{ route('pricing') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('pricing') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Pricing</a>
                    <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">About</a>
                    @auth
                    <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50' }}">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="block px-3 py-3 text-base font-medium rounded-lg border-l-4 {{ request()->routeIs('login') ? 'bg-indigo-50 text-indigo-700 border-indigo-600' : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Log in</a>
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
            <div class="flex flex-col gap-8">
                {{-- Developer showcase --}}
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Developed by</p>
                    <p class="mt-1 text-lg font-semibold text-slate-900">Kent Daniel E. Dulman</p>
                    <p class="mt-1 text-sm text-slate-600">Full Stack Developer — Laravel &amp; Flutter</p>
                    <div class="mt-4 flex flex-wrap gap-4">
                        <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900" aria-label="GitHub">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                            GitHub
                        </a>
                        <a href="https://www.facebook.com/Lustrousity" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900" aria-label="Facebook">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://www.instagram.com/ctrlaltdeefeat/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900" aria-label="Instagram">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                            Instagram
                        </a>
                        <a href="mailto:kenzunknowntv@gmail.com" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900" aria-label="Email">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            kenzunknowntv@gmail.com
                        </a>
                    </div>
                </div>
                {{-- Footer links & copyright --}}
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <span class="text-sm text-slate-500">&copy; {{ date('Y') }} FlowPilot. All rights reserved.</span>
                    <div class="flex gap-6">
                        <a href="{{ route('features') }}" class="text-sm text-slate-500 hover:text-slate-700">Features</a>
                        <a href="{{ route('pricing') }}" class="text-sm text-slate-500 hover:text-slate-700">Pricing</a>
                        <a href="{{ route('about') }}" class="text-sm text-slate-500 hover:text-slate-700">About</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
