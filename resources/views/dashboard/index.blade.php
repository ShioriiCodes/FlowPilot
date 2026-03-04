<x-dashboard-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-slate-800">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    {{-- Stats widgets --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Total Customers --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Customers</p>
                    <p class="text-2xl font-semibold text-slate-900">{{ number_format($totalCustomers) }}</p>
                </div>
            </div>
            <a href="{{ route('customers.index') }}" class="mt-4 inline-block text-sm font-medium text-indigo-600 hover:text-indigo-700">
                View customers →
            </a>
        </div>

        {{-- Total Services --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Services</p>
                    <p class="text-2xl font-semibold text-slate-900">{{ number_format($totalServices) }}</p>
                </div>
            </div>
            <a href="{{ route('services.index') }}" class="mt-4 inline-block text-sm font-medium text-violet-600 hover:text-violet-700">
                View services →
            </a>
        </div>

        {{-- Total Bookings --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Bookings</p>
                    <p class="text-2xl font-semibold text-slate-900">{{ number_format($totalBookings) }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ number_format($bookingsThisMonth) }} this month</p>
                </div>
            </div>
            <a href="{{ route('bookings.index') }}" class="mt-4 inline-block text-sm font-medium text-emerald-600 hover:text-emerald-700">
                View bookings →
            </a>
        </div>

        {{-- Total Revenue --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Revenue</p>
                    <p class="text-2xl font-semibold text-slate-900">${{ number_format($totalRevenue, 2) }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">${{ number_format($revenueThisMonth, 2) }} this month</p>
                </div>
            </div>
            <a href="{{ route('payments.index') }}" class="mt-4 inline-block text-sm font-medium text-amber-600 hover:text-amber-700">
                View payments →
            </a>
        </div>
    </div>

    {{-- Charts --}}
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Bookings per month</h2>
            <div class="mt-4 h-64">
                <canvas id="bookingsChart" width="400" height="256"></canvas>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-800">Revenue per month</h2>
            <div class="mt-4 h-64">
                <canvas id="revenueChart" width="400" height="256"></canvas>
            </div>
        </div>
    </div>

    {{-- Overview --}}
    <div class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-800">Overview</h2>
        <p class="mt-2 text-sm text-slate-600">
            Welcome to FlowPilot. Use the sidebar to manage customers, services, bookings, and payments.
            Charts show the last 12 months.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($chartLabels);

            new Chart(document.getElementById('bookingsChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Bookings',
                        data: @json($bookingsChartData),
                        backgroundColor: 'rgba(99, 102, 241, 0.5)',
                        borderColor: 'rgb(99, 102, 241)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

            new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenue ($)',
                        data: @json($revenueChartData),
                        fill: true,
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-dashboard-layout>
