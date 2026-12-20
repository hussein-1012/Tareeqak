<!DOCTYPE html>
<html lang="en" dir="ltr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tareeqak — Your Way to Learn')</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="relative min-h-screen flex flex-col overflow-x-hidden">
    {{-- Ambient background glows & subtle dots --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="glow-blob absolute -top-32 left-1/4 h-[28rem] w-[28rem] rounded-full bg-violet-600/25 blur-[120px] dark:bg-violet-600/25"></div>
        <div class="glow-blob absolute top-1/3 -right-24 h-[24rem] w-[24rem] rounded-full bg-blue-600/15 blur-[120px]" style="animation-delay: -5s;"></div>
        <div class="hidden dark:block absolute top-24 left-[12%] h-1 w-1 rounded-full bg-white/30"></div>
        <div class="hidden dark:block absolute top-48 right-[18%] h-1.5 w-1.5 rounded-full bg-violet-300/30"></div>
        <div class="hidden dark:block absolute top-80 left-[72%] h-1 w-1 rounded-full bg-blue-300/30"></div>
    </div>

    <header class="sticky top-0 z-40 glass-nav">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl tareeqak-gradient-bg text-base font-extrabold text-white shadow-md shadow-violet-600/25">T</span>
                <span class="text-xl font-extrabold tracking-tight tareeqak-gradient-text">Tareeqak</span>
            </a>

            <nav class="hidden items-center gap-8 md:flex" aria-label="Primary">
                <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-violet-600 dark:text-violet-400' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">Home</a>
                <a href="{{ route('courses.index') }}" class="text-sm font-semibold {{ request()->routeIs('courses.*') ? 'text-violet-600 dark:text-violet-400' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">Courses</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">Dashboard</a>
                @endauth
            </nav>

            <div class="flex items-center gap-3">
                <x-theme-toggle />

                @auth
                    <x-dropdown>
                        <x-slot:trigger>
                            <button type="button" class="flex items-center gap-2 rounded-full p-1 hover:bg-slate-100 dark:hover:bg-white/10 cursor-pointer" aria-label="User menu">
                                <x-avatar :user="auth()->user()" size="sm" />
                                <span class="hidden text-sm font-semibold text-slate-700 dark:text-slate-200 sm:inline">{{ auth()->user()->name }}</span>
                            </button>
                        </x-slot:trigger>
                        <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/10">Dashboard</a>
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/10">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">Log out</button>
                        </form>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-violet-600 dark:text-slate-200 dark:hover:text-violet-300">Log in</a>
                    <x-button :href="route('register')" size="sm">Get started</x-button>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
            <x-flash />
        </div>
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-slate-200/70 py-10 dark:border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg tareeqak-gradient-bg text-xs font-extrabold text-white">T</span>
                <span class="font-bold text-slate-900 dark:text-white">Tareeqak</span>
                <span>— Your Way to Learn.</span>
            </div>
            <p>&copy; {{ date('Y') }} Tareeqak. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
