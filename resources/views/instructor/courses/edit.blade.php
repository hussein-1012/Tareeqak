@extends('layouts.app')

@section('title', 'Edit Course — Instructor')
@section('page-title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <x-card>
            <form method="POST" action="{{ route('instructor.courses.update', $course) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Title" name="title" :value="$course->title" required />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-select label="Category" name="category_id" :selected="$course->category_id" required :options="$categories" />
                    <x-select label="Level" name="level" :selected="$course->level->value" required :options="collect($levels)->mapWithKeys(fn($l) => [$l->value => $l->label()])->all()" />
                </div>
                <x-input label="Summary" name="summary" :value="$course->summary" required />
                <x-textarea label="Description" name="description" :value="$course->description" required rows="5" />
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-input label="Capacity (optional)" name="capacity" type="number" min="1" :value="$course->capacity" />
                    <x-input label="Starts At" name="starts_at" type="date" :value="$course->starts_at?->format('Y-m-d')" />
                    <x-input label="Ends At" name="ends_at" type="date" :value="$course->ends_at?->format('Y-m-d')" />
                </div>
                <x-file-input label="Replace Thumbnail" name="thumbnail" accept="image/*" />

                <div class="flex justify-end gap-2">
                    <x-button :href="route('instructor.courses.index')" variant="secondary">Back</x-button>
                    <x-button type="submit">Save Changes</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Archive Course</h3>
                    <p class="text-xs text-slate-500">Hides the course from the public catalog.</p>
                </div>
                <form method="POST" action="{{ route('instructor.courses.archive', $course) }}">
                    @csrf
                    @method('PATCH')
                    <x-button type="submit" variant="danger" size="sm">Archive</x-button>
                </form>
            </div>
        </x-card>
    </div>
@endsection
