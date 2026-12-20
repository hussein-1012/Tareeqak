@extends('layouts.app')

@section('title', 'Edit Lesson — Tareeqak')
@section('page-title', 'Edit Lesson')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <x-card>
            <form method="POST" action="{{ route('instructor.lessons.update', $lesson) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Title" name="title" :value="$lesson->title" required />
                <x-input label="Position" name="position" type="number" min="1" :value="$lesson->position" />
                <x-textarea label="Description" name="description" :value="$lesson->description" rows="4" />
                <x-input label="External URL" name="url" type="url" :value="$lesson->url" />
                <x-file-input label="Replace Attachment" name="file" hint="PDF, ZIP, or image up to 10 MB." />

                <div class="flex justify-end gap-2">
                    <x-button :href="route('instructor.lessons.index', $lesson->course_id)" variant="secondary">Back</x-button>
                    <x-button type="submit">Save Lesson</x-button>
                </div>
            </form>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-rose-600 dark:text-rose-400">Delete Lesson</h3>
                    <p class="text-xs text-slate-500">This removes the lesson and its uploaded attachment.</p>
                </div>
                <form method="POST" action="{{ route('instructor.lessons.destroy', $lesson) }}" onsubmit="return confirm('Delete this lesson?')">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger" size="sm">Delete</x-button>
                </form>
            </div>
        </x-card>
    </div>
@endsection
