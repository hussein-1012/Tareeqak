@extends('layouts.app')

@section('title', 'Admin Dashboard — Tareeqak')
@section('page-title', 'Platform Analytics')

@push('scripts')
    @vite(['resources/js/charts.js'])
@endpush

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <x-stat-card label="Students" :value="$stats['total_students']" icon="users" accent="blue" />
            <x-stat-card label="Instructors" :value="$stats['total_instructors']" icon="academic" accent="violet" />
            <x-stat-card label="Published" :value="$stats['published_courses']" icon="book" accent="emerald" />
            <x-stat-card label="Enrolments" :value="$stats['active_enrollments']" icon="sparkles" accent="blue" />
            <x-stat-card label="Pending Instructors" :value="$stats['pending_instructors']" icon="users" accent="amber" />
            <x-stat-card label="Pending Suggestions" :value="$stats['pending_suggestions']" icon="lightbulb" accent="rose" />
        </div>

        {{-- Charts --}}
        <div class="grid gap-6 lg:grid-cols-3">
            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Top 5 Courses by Enrolments</h2>
                <div class="mt-4 h-64">
                    <canvas
                        data-chart="bar"
                        data-label="Enrolments"
                        data-labels='@json($stats['top_courses_chart']['labels'])'
                        data-values='@json($stats['top_courses_chart']['values'])'
                    ></canvas>
                </div>
            </x-card>

            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Enrolments (Last 6 Months)</h2>
                <div class="mt-4 h-64">
                    <canvas
                        data-chart="line"
                        data-label="Enrolments"
                        data-labels='@json($stats['enrollments_chart']['labels'])'
                        data-values='@json($stats['enrollments_chart']['values'])'
                    ></canvas>
                </div>
            </x-card>

            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Courses per Category</h2>
                <div class="mt-4 h-64">
                    <canvas
                        data-chart="doughnut"
                        data-label="Courses"
                        data-labels='@json($stats['categories_chart']['labels'])'
                        data-values='@json($stats['categories_chart']['values'])'
                    ></canvas>
                </div>
            </x-card>
        </div>

        {{-- Courses Table & Latest Enrolments --}}
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">All Courses</h2>
                    <x-button :href="route('admin.courses.index')" variant="secondary" size="sm">Manage Courses</x-button>
                </div>

                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Students</th>
                            <th class="px-4 py-3">Instructors</th>
                            <th class="px-4 py-3">Avg Rating</th>
                        </tr>
                    </x-slot:head>
                    @foreach($courses as $course)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $course->title }}</td>
                            <td class="px-4 py-3"><x-badge :color="$course->status->color()">{{ $course->status->label() }}</x-badge></td>
                            <td class="px-4 py-3">{{ $course->active_enrollments_count }}</td>
                            <td class="px-4 py-3">{{ $course->approved_instructors_count }}</td>
                            <td class="px-4 py-3"><x-rating :value="$course->reviews_avg_rating ?? 0" /></td>
                        </tr>
                    @endforeach
                </x-table>

                <x-pagination :paginator="$courses" />
            </div>

            <x-card class="h-fit">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Latest Enrolments</h2>
                <div class="mt-4 space-y-3">
                    @forelse($stats['latest_enrollments'] as $enrollment)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/70 p-3 text-xs dark:border-white/10">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <x-avatar :user="$enrollment->student" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $enrollment->student?->name }}</p>
                                    <p class="truncate text-slate-500">{{ $enrollment->course?->title }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 text-slate-400">{{ $enrollment->enrolled_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No enrolments yet.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
