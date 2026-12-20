@extends('layouts.guest')

@section('title', 'Forgot Password — Tareeqak')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Reset password</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Enter your email and we'll send you a reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-input label="Email address" name="email" type="email" required autofocus />
        <x-button type="submit" class="w-full">Send reset link</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
        <a href="{{ route('login') }}" class="font-semibold text-violet-600 hover:underline dark:text-violet-400">Back to login</a>
    </p>
@endsection
