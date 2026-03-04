<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-slate-800">Notifications</h1>
            @if(auth()->user()->unreadNotifications()->count() > 0)
            <form method="post" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-700">Mark all as read</button>
            </form>
            @endif
        </div>
    </x-slot>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <ul class="divide-y divide-slate-200">
            @forelse($notifications as $notification)
            @php $data = $notification->data; @endphp
            <li class="{{ $notification->read_at ? 'bg-slate-50/50' : '' }}">
                <a href="{{ $data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50">
                    <p class="text-sm text-slate-800">{{ $data['message'] ?? 'Notification' }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                </a>
            </li>
            @empty
            <li class="px-4 py-8 text-center text-sm text-slate-500">No notifications yet</li>
            @endforelse
        </ul>
    </div>
</x-dashboard-layout>
