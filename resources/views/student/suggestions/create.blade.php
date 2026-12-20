@extends('layouts.app')

@section('title', 'Suggest a Course — Tareeqak')
@section('page-title', 'Suggest a Course')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-card>
            <form method="POST" action="{{ route('student.suggestions.store') }}" class="space-y-4">
                @csrf
                <x-input label="Course Title" name="title" required placeholder="e.g. Mastering PostgreSQL Performance" />
                <x-select label="Category (optional)" name="category_id" placeholder="Select category" :options="$categories" />
                <x-textarea label="Why would this course be helpful?" name="description" required rows="5" placeholder="Describe the topics you'd like covered..." />

                <div class="flex justify-end gap-2">
                    <x-button :href="route('student.suggestions.index')" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Submit Suggestion</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
