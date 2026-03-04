<x-dashboard-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-slate-800">
            {{ __('Settings') }}
        </h1>
        <p class="mt-0.5 text-sm text-slate-500">
            {{ __('Manage your account and security.') }}
        </p>
    </x-slot>

    <div class="space-y-8 max-w-2xl">
        {{-- Profile information --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ __('Profile Information') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __("Update your account's profile information and email address.") }}
                </p>
            </div>
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Password --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ __('Update Password') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Ensure your account is using a long, random password to stay secure.') }}
                </p>
            </div>
            @include('profile.partials.update-password-form')
        </div>

        {{-- Delete account --}}
        <div class="rounded-xl border border-red-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ __('Delete Account') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-dashboard-layout>
