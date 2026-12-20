<!DOCTYPE html>
<html lang="en" dir="ltr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Tareeqak')</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body x-data="{ sidebarOpen: false }" class="relative min-h-screen overflow-x-hidden">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="glow-blob absolute -top-32 left-1/3 h-96 w-96 rounded-full bg-violet-600/20 blur-[130px]"></div>
    </div>

    @php
        $user = auth()->user();
        $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
        $recentNotifications = $user ? $user->unreadNotifications()->latest()->limit(5)->get() : collect();
    @endphp

    <div class="flex min-h-screen">
        {{-- Mobile backdrop --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200/80 bg-white/90 backdrop-blur-xl transition-transform duration-200 lg:static dark:border-white/10 dark:bg-[#09091f]/90"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-200/70 px-5 dark:border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl tareeqak-gradient-bg text-sm font-extrabold text-white">T</span>
                    <span class="text-lg font-extrabold tracking-tight tareeqak-gradient-text">Tareeqak</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-slate-400 lg:hidden" aria-label="Close sidebar">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="Sidebar">
                @if($user?->isAdmin())
                    <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Admin</p>
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="chart">Dashboard</x-nav-link>
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">Users & Approvals</x-nav-link>
                    <x-nav-link :href="route('admin.courses.index')" :active="request()->routeIs('admin.courses.*')" icon="book">Courses</x-nav-link>
                    <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="sparkles">Categories</x-nav-link>
                    <x-nav-link :href="route('admin.suggestions.index')" :active="request()->routeIs('admin.suggestions.*')" icon="lightbulb">Suggestions</x-nav-link>
                @elseif($user?->isInstructor())
                    <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Instructor</p>
                    <x-nav-link :href="route('instructor.dashboard')" :active="request()->routeIs('instructor.dashboard')" icon="chart">Dashboard</x-nav-link>
                    <x-nav-link :href="route('instructor.courses.index')" :active="request()->routeIs('instructor.courses.*') || request()->routeIs('instructor.lessons.*')" icon="book">My Courses</x-nav-link>
                @else
                    <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Student</p>
                    <x-nav-link :href="route('student.dashboard')" :active="request()->routeIs('student.dashboard')" icon="chart">Dashboard</x-nav-link>
                    <x-nav-link :href="route('student.courses.index')" :active="request()->routeIs('student.courses.*')" icon="book">My Courses</x-nav-link>
                    <x-nav-link :href="route('student.suggestions.index')" :active="request()->routeIs('student.suggestions.*')" icon="lightbulb">Suggestions</x-nav-link>
                @endif

                <div class="pt-4">
                    <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Platform</p>
                    <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')" icon="academic">Browse Catalog</x-nav-link>
                    <x-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')" icon="bell">Notifications</x-nav-link>
                    <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')" icon="users">Profile</x-nav-link>
                </div>
            </nav>

            <div class="border-t border-slate-200/70 p-4 dark:border-white/10">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$user" size="sm" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user?->name }}</p>
                        <x-badge :color="$user?->role?->color() ?? 'slate'">{{ $user?->role?->label() }}</x-badge>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 glass-nav px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-white/10" aria-label="Open menu">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <h1 class="text-lg font-bold text-slate-900 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <x-theme-toggle />

                    {{-- Notifications Bell --}}
                    <x-dropdown width="w-80">
                        <x-slot:trigger>
                            <button type="button" class="relative inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white/80 text-slate-700 hover:border-violet-400 dark:border-white/10 dark:bg-white/[0.05] dark:text-slate-200 cursor-pointer" aria-label="Notifications">
                                <x-icon name="bell" class="h-4 w-4" />
                                @if($unreadCount > 0)
                                    <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full tareeqak-gradient-bg px-1 text-[10px] font-bold text-white">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>
                        </x-slot:trigger>
                        <div class="flex items-center justify-between px-3 py-2 border-b border-slate-200/70 dark:border-white/10">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Notifications</span>
                            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-violet-600 dark:text-violet-400">View all</a>
                        </div>
                        @forelse($recentNotifications as $notification)
                            <div class="rounded-xl px-3 py-2 text-xs hover:bg-slate-100 dark:hover:bg-white/10">
                                <p class="font-semibold text-slate-800 dark:text-slate-100">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                <p class="mt-0.5 text-slate-500 dark:text-slate-400 line-clamp-2">{{ $notification->data['message'] ?? '' }}</p>
                            </div>
                        @empty
                            <p class="px-3 py-4 text-center text-xs text-slate-500 dark:text-slate-400">No unread notifications.</p>
                        @endforelse
                    </x-dropdown>

                    <x-dropdown>
                        <x-slot:trigger>
                            <button type="button" class="flex items-center gap-2 rounded-full p-1 hover:bg-slate-100 dark:hover:bg-white/10 cursor-pointer" aria-label="Account menu">
                                <x-avatar :user="$user" size="sm" />
                            </button>
                        </x-slot:trigger>
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/10">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-500/10 dark:text-rose-400 cursor-pointer">Log out</button>
                        </form>
                    </x-dropdown>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <x-flash />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
