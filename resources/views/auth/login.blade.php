@extends('layouts.guest')

@section('title', 'Log in — Tareeqak')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Welcome back</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Sign in to continue your learning journey.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-input label="Email address" name="email" type="email" required autofocus autocomplete="email" placeholder="you@example.com" />
        <x-input label="Password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" />

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-violet-600 focus:ring-violet-500 dark:border-white/20 dark:bg-white/5">
                <span>Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="font-semibold text-violet-600 hover:underline dark:text-violet-400">Forgot password?</a>
        </div>

        <x-button type="submit" class="w-full" size="lg">Log in</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-violet-600 hover:underline dark:text-violet-400">Create one</a>
    </p>
@endsection
