@extends('layouts.guest')

@section('title', 'Set New Password — Tareeqak')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Choose a new password</h1>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-input label="Email address" name="email" type="email" :value="$request->email" required autofocus />
        <x-input label="New password" name="password" type="password" required />
        <x-input label="Confirm password" name="password_confirmation" type="password" required />

        <x-button type="submit" class="w-full">Reset password</x-button>
    </form>
@endsection
