@extends('layouts.app')

@section('title', 'Profile — Tareeqak')
@section('page-title', 'Profile Settings')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <x-card>
            <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                <x-avatar :user="$user" size="xl" />
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                        <x-badge :color="$user->role->color()">{{ $user->role->label() }}</x-badge>
                        <x-badge :color="$user->status->color()">{{ $user->status->label() }}</x-badge>
                    </div>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                    <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">Member since {{ $user->created_at->format('M Y') }}</p>
                </div>
            </div>
        </x-card>

        <x-card>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Personal Information</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Update your profile details and avatar.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-input label="Full name" name="name" :value="$user->name" required />
                    <x-input label="Phone" name="phone" :value="$user->phone" placeholder="+20 100 000 0000" />
                </div>

                @if($user->isInstructor())
                    <x-input label="Headline" name="headline" :value="$user->headline" placeholder="e.g. Senior Laravel Developer" />
                @endif

                <x-textarea label="Bio" name="bio" :value="$user->bio" rows="3" placeholder="Tell students or instructors a little about yourself..." />

                <x-file-input label="Avatar" name="avatar" accept="image/*" hint="JPG, PNG, or WEBP up to 2 MB." />

                <div class="flex justify-end">
                    <x-button type="submit">Save changes</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Update Password</h3>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <x-input label="Current password" name="current_password" type="password" required />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-input label="New password" name="password" type="password" required />
                    <x-input label="Confirm new password" name="password_confirmation" type="password" required />
                </div>

                <div class="flex justify-end">
                    <x-button type="submit">Update password</x-button>
                </div>
            </form>
        </x-card>

        <x-card class="border-rose-500/20">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-rose-600 dark:text-rose-400">Delete Account</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Once deleted, your account will be deactivated.</p>
                </div>
                <x-button variant="danger" x-data @click="$dispatch('open-modal', 'delete-account')">Delete Account</x-button>
            </div>
        </x-card>
    </div>

    <x-modal name="delete-account" title="Confirm Account Deletion">
        <p class="text-sm text-slate-600 dark:text-slate-300">Please enter your password to confirm you want to delete your account.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-4">
            @csrf
            @method('DELETE')
            <x-input label="Password" name="password" type="password" required />
            <div class="flex justify-end gap-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'delete-account')">Cancel</x-button>
                <x-button type="submit" variant="danger">Delete Account</x-button>
            </div>
        </form>
    </x-modal>
@endsection
