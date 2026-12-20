@extends('layouts.app')

@section('title', 'Student Dashboard — Tareeqak')
@section('page-title', 'Student Dashboard')

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Enrolled Courses" :value="$enrollments->count()" icon="book" accent="blue" />
            <x-stat-card label="Completed Courses" :value="$completedCount" icon="check-circle" accent="emerald" />
            <x-stat-card label="Lessons Completed" :value="$completedLessonIds->count()" icon="sparkles" accent="violet" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Continue Learning</h2>
                    <a href="{{ route('student.courses.index') }}" class="text-xs font-semibold text-violet-600 hover:underline dark:text-violet-400">View all</a>
                </div>

                @forelse($enrollments->take(4) as $enrollment)
                    <x-card hover>
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <x-badge :color="$enrollment->status->color()">{{ $enrollment->status->label() }}</x-badge>
                                    @if($enrollment->course?->category)
                                        <x-badge color="purple">{{ $enrollment->course->category->name }}</x-badge>
                                    @endif
                                </div>
                                <h3 class="mt-2 truncate text-base font-bold text-slate-900 dark:text-white">{{ $enrollment->course?->title }}</h3>
                                <div class="mt-3 max-w-sm">
                                    <x-progress-bar :value="$enrollment->progress_percent" />
                                </div>
                            </div>
                            <x-button :href="route('student.learn', $enrollment->course)" size="sm">Continue</x-button>
                        </div>
                    </x-card>
                @empty
                    <x-empty-state title="No active courses" description="Explore the catalog and enrol in your first course." icon="book">
                        <x-button :href="route('courses.index')">Browse Courses</x-button>
                    </x-empty-state>
                @endforelse
            </div>

            <div class="space-y-6">
                <x-card>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Recent Announcements</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($recentAnnouncements as $announcement)
                            <div class="rounded-xl border border-slate-200/70 p-3 text-xs dark:border-white/10">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</p>
                                <p class="mt-0.5 text-violet-600 dark:text-violet-400">{{ $announcement->course?->title }}</p>
                                <p class="mt-1 text-slate-500 dark:text-slate-400 line-clamp-2">{{ $announcement->body }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 dark:text-slate-400">No announcements yet.</p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">My Suggestions</h2>
                        <a href="{{ route('student.suggestions.create') }}" class="text-xs font-semibold text-violet-600 hover:underline dark:text-violet-400">+ Suggest</a>
                    </div>
                    <div class="mt-4 space-y-2.5">
                        @forelse($mySuggestions as $suggestion)
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="truncate font-medium text-slate-700 dark:text-slate-200">{{ $suggestion->title }}</span>
                                <x-badge :color="$suggestion->status->color()">{{ $suggestion->status->label() }}</x-badge>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 dark:text-slate-400">No suggestions submitted yet.</p>
                        @endforelse
                    </div>
                </x-card>
            </div>
        </div>
    </div>
@endsection
