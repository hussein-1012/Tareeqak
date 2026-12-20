@extends('layouts.app')

@section('title', 'My Courses — Instructor')
@section('page-title', 'My Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage your assigned courses, lessons, and students.</p>
            <x-button :href="route('instructor.courses.create')">Create Course</x-button>
        </div>

        @if($courses->isNotEmpty())
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Course</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Lessons</th>
                        <th class="px-4 py-3">Students</th>
                        <th class="px-4 py-3">Rating</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </x-slot:head>
                @foreach($courses as $course)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900 dark:text-white">{{ $course->title }}</p>
                            <p class="text-xs text-slate-500">{{ $course->category?->name }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :color="$course->status->color()">{{ $course->status->label() }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $course->lessons_count }}</td>
                        <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $course->active_enrollments_count }}</td>
                        <td class="px-4 py-3">
                            <x-rating :value="$course->reviews_avg_rating ?? 0" />
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('instructor.lessons.index', $course)" variant="secondary" size="sm">Lessons</x-button>
                                <x-button :href="route('instructor.courses.students', $course)" variant="secondary" size="sm">Students</x-button>
                                <x-button :href="route('instructor.courses.edit', $course)" variant="ghost" size="sm">Edit</x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$courses" />
        @else
            <x-empty-state title="No courses yet" description="Create your first course to submit it for publishing." icon="book">
                <x-button :href="route('instructor.courses.create')">Create Course</x-button>
            </x-empty-state>
        @endif
    </div>
@endsection
