@extends('layouts.guest')

@section('title', 'Verify Email — Tareeqak')

@section('content')
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/15 text-violet-600 dark:text-violet-400">
            <x-icon name="sparkles" class="h-7 w-7" />
        </div>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">Verify your email</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            Thanks for signing up! Before getting started, please verify your email address by clicking the link we sent to
            <span class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->email }}</span>.
        </p>
    </div>

    <div class="mt-6 flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button type="submit" class="w-full">Resend verification email</x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button type="submit" variant="ghost" class="w-full">Log out</x-button>
        </form>
    </div>
@endsection
