@extends('layouts.app')

@section('title', 'My Courses — Tareeqak')
@section('page-title', 'My Enrolled Courses')

@section('content')
    <div class="space-y-6">
        @forelse($enrollments as $enrollment)
            <x-card hover>
                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :color="$enrollment->status->color()">{{ $enrollment->status->label() }}</x-badge>
                            @if($enrollment->course?->category)
                                <x-badge color="purple">{{ $enrollment->course->category->name }}</x-badge>
                            @endif
                            <span class="text-xs text-slate-400">Enrolled {{ $enrollment->enrolled_at->format('M d, Y') }}</span>
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">{{ $enrollment->course?->title }}</h2>
                        <div class="mt-3 max-w-md">
                            <x-progress-bar :value="$enrollment->progress_percent" />
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <x-button :href="route('student.learn', $enrollment->course)" size="sm">Open Course</x-button>
                        <form method="POST" action="{{ route('student.drop', $enrollment->course) }}" onsubmit="return confirm('Drop this course?')">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="ghost" size="sm" class="text-rose-500">Drop</x-button>
                        </form>
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="No enrolled courses" description="Find a course in the catalog to start learning." icon="book">
                <x-button :href="route('courses.index')">Explore Catalog</x-button>
            </x-empty-state>
        @endforelse

        <x-pagination :paginator="$enrollments" />
    </div>
@endsection
