@extends('layouts.app')

@section('title', 'Create Course — Instructor')
@section('page-title', 'Create Course')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-card>
            <form method="POST" action="{{ route('instructor.courses.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <x-input label="Title" name="title" required />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-select label="Category" name="category_id" required placeholder="Select category" :options="$categories" />
                    <x-select label="Level" name="level" required :options="collect($levels)->mapWithKeys(fn($l) => [$l->value => $l->label()])->all()" />
                </div>
                <x-input label="Summary" name="summary" required placeholder="Short 1-2 line overview" />
                <x-textarea label="Description" name="description" required rows="5" />
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-input label="Capacity (optional)" name="capacity" type="number" min="1" />
                    <x-input label="Starts At" name="starts_at" type="date" />
                    <x-input label="Ends At" name="ends_at" type="date" />
                </div>
                <x-file-input label="Thumbnail" name="thumbnail" accept="image/*" hint="JPG, PNG, or WEBP up to 2 MB." />

                <div class="flex justify-end gap-2">
                    <x-button :href="route('instructor.courses.index')" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Submit for Approval</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
