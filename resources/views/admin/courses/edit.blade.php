@extends('layouts.app')

@section('title', 'Edit Course — Admin')
@section('page-title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-card>
            <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Title" name="title" :value="$course->title" required />
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-select label="Category" name="category_id" :selected="$course->category_id" required :options="$categories" />
                    <x-select label="Level" name="level" :selected="$course->level->value" required :options="collect($levels)->mapWithKeys(fn($l) => [$l->value => $l->label()])->all()" />
                    <x-select label="Status" name="status" :selected="$course->status->value" required :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />
                </div>
                <x-input label="Summary" name="summary" :value="$course->summary" required />
                <x-textarea label="Description" name="description" :value="$course->description" required rows="5" />
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-input label="Capacity (optional)" name="capacity" type="number" min="1" :value="$course->capacity" />
                    <x-input label="Starts At" name="starts_at" type="date" :value="$course->starts_at?->format('Y-m-d')" />
                    <x-input label="Ends At" name="ends_at" type="date" :value="$course->ends_at?->format('Y-m-d')" />
                </div>
                @php $assignedIds = old('instructor_ids', $course->approvedInstructors->pluck('id')->all()); @endphp
                <div class="space-y-1.5">
                    <label for="instructor_ids" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Assign Instructors</label>
                    <select id="instructor_ids" name="instructor_ids[]" multiple class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-[#0f0f2a] dark:text-white" size="4">
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}" @selected(in_array($instructor->id, $assignedIds))>{{ $instructor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-file-input label="Replace Thumbnail" name="thumbnail" accept="image/*" />

                <div class="flex justify-end gap-2">
                    <x-button :href="route('admin.courses.index')" variant="secondary">Back</x-button>
                    <x-button type="submit">Save Changes</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
