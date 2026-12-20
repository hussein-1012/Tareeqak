@extends('layouts.app')

@section('title', 'Manage Lessons — Tareeqak')
@section('page-title', 'Lessons & Announcements: '.$course->title)

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Lessons List & Reorder --}}
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Lessons ({{ $course->lessons->count() }})</h2>
                    <x-button :href="route('instructor.courses.index')" variant="ghost" size="sm">Back</x-button>
                </div>

                @if($course->lessons->isNotEmpty())
                    <form method="POST" action="{{ route('instructor.lessons.reorder', $course) }}" class="mt-4 space-y-3">
                        @csrf
                        @foreach($course->lessons as $lesson)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/70 p-3 dark:border-white/10">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="number"
                                        name="positions[{{ $lesson->id }}]"
                                        value="{{ $lesson->position }}"
                                        min="1"
                                        aria-label="Position for {{ $lesson->title }}"
                                        class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-xs font-bold dark:border-white/15 dark:bg-white/[0.04] dark:text-white"
                                    >
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $lesson->title }}</p>
                                        @if($lesson->url || $lesson->file_path)
                                            <p class="text-xs text-slate-400">
                                                {{ $lesson->url ? 'External URL' : '' }}
                                                {{ $lesson->url && $lesson->file_path ? '·' : '' }}
                                                {{ $lesson->file_path ? 'Attachment' : '' }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-button :href="route('instructor.lessons.edit', $lesson)" variant="secondary" size="sm">Edit</x-button>
                                </div>
                            </div>
                        @endforeach

                        <div class="flex justify-end pt-2">
                            <x-button type="submit" variant="secondary" size="sm">Save Order</x-button>
                        </div>
                    </form>
                @else
                    <p class="mt-4 text-sm text-slate-500">No lessons yet. Add your first lesson on the right.</p>
                @endif
            </x-card>

            {{-- Announcements --}}
            <x-card>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Post Announcement</h2>
                <form method="POST" action="{{ route('instructor.announcements.store', $course) }}" class="mt-4 space-y-3">
                    @csrf
                    <x-input label="Title" name="title" required placeholder="e.g. Week 2 Live Q&A Notes" />
                    <x-textarea label="Message" name="body" required rows="3" placeholder="Write your announcement to enrolled students..." />
                    <div class="flex justify-end">
                        <x-button type="submit" size="sm">Send Announcement</x-button>
                    </div>
                </form>

                @if($course->announcements->isNotEmpty())
                    <div class="mt-6 space-y-3 border-t border-slate-200/70 pt-4 dark:border-white/10">
                        @foreach($course->announcements as $announcement)
                            <div class="flex items-start justify-between gap-3 rounded-xl border border-slate-200/70 p-3 text-sm dark:border-white/10">
                                <div>
                                    <p class="font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</p>
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">{{ $announcement->body }}</p>
                                    <p class="mt-1 text-[11px] text-slate-400">{{ $announcement->created_at->diffForHumans() }}</p>
                                </div>
                                <form method="POST" action="{{ route('instructor.announcements.destroy', $announcement) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="ghost" size="sm" class="text-rose-500">Delete</x-button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Add Lesson Form --}}
        <x-card class="h-fit">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Add Lesson</h2>
            <form method="POST" action="{{ route('instructor.lessons.store', $course) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <x-input label="Title" name="title" required />
                <x-textarea label="Description" name="description" rows="4" />
                <x-input label="External URL (optional)" name="url" type="url" placeholder="https://..." />
                <x-file-input label="Attachment (optional)" name="file" hint="PDF, ZIP, or image up to 10 MB." />
                <x-button type="submit" class="w-full">Add Lesson</x-button>
            </form>
        </x-card>
    </div>
@endsection
