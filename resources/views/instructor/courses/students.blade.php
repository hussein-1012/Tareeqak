@extends('layouts.app')

@section('title', 'Course Students — Tareeqak')
@section('page-title', 'Students: '.$course->title)

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <form method="GET" class="flex items-center gap-2">
                <x-input name="search" :value="$search" placeholder="Search by name or email..." />
                <x-button type="submit" size="sm">Search</x-button>
            </form>
            <x-button :href="route('instructor.courses.index')" variant="secondary" size="sm">Back to Courses</x-button>
        </div>

        @if($enrollments->isNotEmpty())
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Enrolled</th>
                        <th class="px-4 py-3">Progress</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </x-slot:head>
                @foreach($enrollments as $enrollment)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <x-avatar :user="$enrollment->student" size="sm" />
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $enrollment->student?->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $enrollment->student?->email }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $enrollment->enrolled_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3 w-48">
                            <x-progress-bar :value="$enrollment->progress_percent" :show-label="true" />
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :color="$enrollment->status->color()">{{ $enrollment->status->label() }}</x-badge>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$enrollments" />
        @else
            <x-empty-state title="No students enrolled" description="Students who enrol in this course will appear here." icon="users" />
        @endif
    </div>
@endsection
