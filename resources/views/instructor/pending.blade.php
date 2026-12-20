@extends('layouts.app')

@section('title', 'Awaiting Approval — Tareeqak')
@section('page-title', 'Account Pending Approval')

@section('content')
    <div class="mx-auto max-w-xl py-10">
        <x-card class="text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-500/15 text-amber-500">
                <x-icon name="academic" class="h-8 w-8" />
            </div>
            <h2 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">Awaiting Admin Approval</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                Your instructor account has been verified and is currently under review by an administrator.
                You'll receive an email as soon as your account is approved.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <x-button :href="route('courses.index')" variant="secondary">Browse Catalog</x-button>
                <x-button :href="route('profile.edit')">Edit Profile</x-button>
            </div>
        </x-card>
    </div>
@endsection
