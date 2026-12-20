@extends('layouts.app')

@section('title', 'Course Students — Admin')
@section('page-title', 'Enrolled Students: '.$course->title)

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            <x-button :href="route('admin.courses.index')" variant="secondary" size="sm">Back to Courses</x-button>
        </div>

        @if($enrollments->isNotEmpty())
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Enrolled At</th>
                    </tr>
                </x-slot:head>
                @foreach($enrollments as $enrollment)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <x-avatar :user="$enrollment->student" size="sm" />
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $enrollment->student?->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $enrollment->student?->email }}</td>
                        <td class="px-4 py-3"><x-badge :color="$enrollment->status->color()">{{ $enrollment->status->label() }}</x-badge></td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $enrollment->enrolled_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$enrollments" />
        @else
            <x-empty-state title="No students enrolled" description="No students have enrolled in this course yet." icon="users" />
        @endif
    </div>
@endsection
