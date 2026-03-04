<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-xl font-semibold text-slate-800">Bookings</h1>
            @if(auth()->user()->canModifyBookings())
            <a href="{{ route('bookings.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                New Booking
            </a>
            @endif
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div x-data="{ view: 'list' }" class="space-y-4">
        <div class="flex gap-2">
            <button @click="view = 'list'" :class="view === 'list' ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300'"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors">
                List
            </button>
            <button @click="view = 'calendar'" :class="view === 'calendar' ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300'"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors">
                Calendar
            </button>
        </div>

        <div x-show="view === 'list'" x-cloak class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Customer</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Service</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date & Time</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-slate-900">{{ $booking->customer->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $booking->service->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $booking->scheduled_at->format('M j, Y g:i A') }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-emerald-100 text-emerald-800',
                                        'cancelled' => 'bg-slate-100 text-slate-600',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClasses[$booking->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                @if(auth()->user()->canModifyBookings())
                                <a href="{{ route('bookings.edit', $booking) }}" class="font-medium text-indigo-600 hover:text-indigo-700">Edit</a>
                                <span class="mx-2 text-slate-300">|</span>
                                <form action="{{ route('bookings.destroy', $booking) }}" method="post" class="inline" onsubmit="return confirm('Delete this booking?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                                </form>
                                @else
                                <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                No bookings yet.
                                @if(auth()->user()->canModifyBookings())
                                <a href="{{ route('bookings.create') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Create your first booking</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bookings->hasPages())
            <div class="border-t border-slate-200 bg-slate-50 px-4 py-2">
                {{ $bookings->links() }}
            </div>
        @endif
        </div>

        <div x-show="view === 'calendar'" x-cloak class="rounded-xl border border-slate-200 bg-white shadow-sm p-4">
            <div id="bookings-calendar"></div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('bookings-calendar');
            if (!calendarEl) return;
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
                events: '{{ route("bookings.calendar-events") }}',
                eventClick: function(info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
            });
            calendar.render();
        });
    </script>
</x-dashboard-layout>
