<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('services.index') }}" class="text-slate-400 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <h1 class="text-xl font-semibold text-slate-800">Edit Service</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ route('services.update', $service) }}" method="post" class="space-y-5">
                @csrf
                @method('patch')

                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-slate-700" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('name', $service->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="price" :value="__('Price ($)')" class="text-slate-700" />
                        <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('price', $service->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="duration_minutes" :value="__('Duration (minutes)')" class="text-slate-700" />
                        <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="1" max="1440" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :value="old('duration_minutes', $service->duration_minutes)" />
                        <x-input-error :messages="$errors->get('duration_minutes')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" class="text-slate-700" />
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $service->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Update Service
                    </button>
                    <a href="{{ route('services.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
