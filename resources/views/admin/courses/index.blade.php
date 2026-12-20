@extends('layouts.app')

@section('title', 'Courses — Admin')
@section('page-title', 'Courses Management')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <form method="GET" class="grid flex-1 gap-3 sm:grid-cols-3">
                <x-input name="search" :value="$search" placeholder="Search title..." />
                <x-select name="status" :selected="$status" placeholder="All statuses" :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />
                <div class="flex gap-2">
                    <x-button type="submit" size="sm">Filter</x-button>
                    <x-button :href="route('admin.courses.index')" variant="ghost" size="sm">Reset</x-button>
                </div>
            </form>

            <x-button :href="route('admin.courses.create')">+ New Course</x-button>
        </div>

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Instructors</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Students</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </x-slot:head>
            @foreach($courses as $course)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
                    <td class="px-4 py-3">
                        <p class="font-bold text-slate-900 dark:text-white">{{ $course->title }}</p>
                        <p class="text-xs text-slate-500">{{ $course->category?->name }} &middot; {{ $course->level->label() }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                        {{ $course->approvedInstructors->pluck('name')->join(', ') ?: 'Unassigned' }}
                    </td>
                    <td class="px-4 py-3"><x-badge :color="$course->status->color()">{{ $course->status->label() }}</x-badge></td>
                    <td class="px-4 py-3">{{ $course->active_enrollments_count }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                            @if($course->status !== \App\Enums\CourseStatus::Published)
                                <form method="POST" action="{{ route('admin.courses.publish', $course) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" size="sm" variant="success">Publish</x-button>
                                </form>
                            @endif
                            <x-button :href="route('admin.courses.students', $course)" variant="secondary" size="sm">Students</x-button>
                            <x-button :href="route('admin.courses.edit', $course)" variant="ghost" size="sm">Edit</x-button>
                            <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="ghost" size="sm" class="text-rose-500">Delete</x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$courses" />
    </div>
@endsection
