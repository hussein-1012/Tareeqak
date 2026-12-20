@extends('layouts.guest')

@section('title', 'Create Account — Tareeqak')

@section('content')
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Start your path</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Create your Tareeqak account in seconds.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{ role: '{{ old('role', 'student') }}' }" class="space-y-4">
        @csrf

        <div>
            <span class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-2">I want to join as</span>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer rounded-xl border p-3 text-center transition"
                    :class="role === 'student' ? 'border-violet-500 bg-violet-500/10 text-violet-700 dark:text-violet-300' : 'border-slate-300 dark:border-white/15 text-slate-600 dark:text-slate-300'">
                    <input type="radio" name="role" value="student" x-model="role" class="sr-only">
                    <span class="block text-sm font-bold">Student</span>
                    <span class="block text-[11px] opacity-75">Learn &amp; grow</span>
                </label>
                <label class="cursor-pointer rounded-xl border p-3 text-center transition"
                    :class="role === 'instructor' ? 'border-violet-500 bg-violet-500/10 text-violet-700 dark:text-violet-300' : 'border-slate-300 dark:border-white/15 text-slate-600 dark:text-slate-300'">
                    <input type="radio" name="role" value="instructor" x-model="role" class="sr-only">
                    <span class="block text-sm font-bold">Instructor</span>
                    <span class="block text-[11px] opacity-75">Teach courses</span>
                </label>
            </div>
            @error('role')
                <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <x-input label="Full name" name="name" required autofocus autocomplete="name" placeholder="Hussein Mohamed" />
        <x-input label="Email address" name="email" type="email" required autocomplete="email" placeholder="you@example.com" />

        <div x-show="role === 'instructor'" x-cloak class="space-y-4 rounded-xl border border-violet-500/20 bg-violet-500/5 p-4">
            <x-input label="Professional headline" name="headline" placeholder="e.g. Senior Laravel Developer" />

            @if($courses->isNotEmpty())
                <div class="space-y-1.5">
                    <label for="course_ids" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
                        Courses you'd like to teach (optional)
                    </label>
                    <select id="course_ids" name="course_ids[]" multiple class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-violet-500 focus:outline-none dark:border-white/15 dark:bg-[#0f0f2a] dark:text-white" size="4">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected(in_array($course->id, old('course_ids', [])))>
                                {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Hold Ctrl/Cmd to select multiple. Admin will approve your account &amp; assignments.</p>
                </div>
            @endif
        </div>

        <x-input label="Password" name="password" type="password" required autocomplete="new-password" placeholder="Minimum 8 characters" />
        <x-input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />

        <x-button type="submit" class="w-full" size="lg">Create account</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-violet-600 hover:underline dark:text-violet-400">Log in</a>
    </p>
@endsection
