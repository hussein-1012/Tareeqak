@extends('layouts.app')

@section('title', 'Instructor Dashboard — Tareeqak')
@section('page-title', 'Instructor Dashboard')

@push('scripts')
    @vite(['resources/js/charts.js'])
@endpush

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Students" :value="$stats['total_students']" icon="users" accent="blue" />
            <x-stat-card label="My Courses" :value="$stats['courses_count']" icon="book" accent="violet" />
            <x-stat-card label="Average Rating" :value="number_format($stats['average_rating'], 1)" :count-up="false" icon="sparkles" accent="amber" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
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
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Students per Course</h2>
                <div class="mt-4 h-64">
                    <canvas
                        data-chart="bar"
                        data-label="Students"
                        data-labels='@json($stats['students_per_course_chart']['labels'])'
                        data-values='@json($stats['students_per_course_chart']['values'])'
                    ></canvas>
                </div>
            </x-card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Latest Enrolments</h2>
                <div class="mt-4 space-y-3">
                    @forelse($stats['latest_enrollments'] as $enrollment)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/70 p-3 text-sm dark:border-white/10">
                            <div class="flex items-center gap-3 min-w-0">
                                <x-avatar :user="$enrollment->student" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $enrollment->student?->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $enrollment->course?->title }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-slate-400">{{ $enrollment->enrolled_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 dark:text-slate-400">No enrolments yet.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Latest Reviews</h2>
                <div class="mt-4 space-y-3">
                    @forelse($stats['latest_reviews'] as $review)
                        <div class="rounded-xl border border-slate-200/70 p-3 text-sm dark:border-white/10">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $review->user?->name }}</span>
                                <x-rating :value="$review->rating" />
                            </div>
                            <p class="mt-0.5 text-xs text-violet-600 dark:text-violet-400">{{ $review->course?->title }}</p>
                            @if($review->comment)
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 dark:text-slate-400">No reviews yet.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
