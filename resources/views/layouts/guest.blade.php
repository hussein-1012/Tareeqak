<!DOCTYPE html>
<html lang="en" dir="ltr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tareeqak')</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen flex flex-col justify-center px-4 py-12 overflow-x-hidden">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="glow-blob absolute -top-24 left-1/3 h-96 w-96 rounded-full bg-violet-600/25 blur-[120px]"></div>
        <div class="glow-blob absolute bottom-0 right-1/4 h-80 w-80 rounded-full bg-blue-600/15 blur-[120px]" style="animation-delay: -6s;"></div>
    </div>

    <div class="fixed right-4 top-4 z-40">
        <x-theme-toggle />
    </div>

    <div class="mx-auto w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl tareeqak-gradient-bg text-lg font-extrabold text-white shadow-lg shadow-violet-600/25">T</span>
            <span class="text-2xl font-extrabold tracking-tight tareeqak-gradient-text">Tareeqak</span>
        </a>

        <x-flash />

        <x-card padding="p-8">
            @yield('content')
        </x-card>
    </div>
</body>
</html>
