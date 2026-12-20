@extends('layouts.app')

@section('title', 'Course Suggestions — Tareeqak')
@section('page-title', 'Course Suggestions')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <p class="text-sm text-slate-500 dark:text-slate-400">Request new courses or upvote suggestions from other students.</p>
            <x-button :href="route('student.suggestions.create')">Suggest a Course</x-button>
        </div>

        <div class="space-y-4">
            @forelse($suggestions as $suggestion)
                <x-card hover>
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :color="$suggestion->status->color()">{{ $suggestion->status->label() }}</x-badge>
                                @if($suggestion->category)
                                    <x-badge color="purple">{{ $suggestion->category->name }}</x-badge>
                                @endif
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $suggestion->title }}</h2>
                            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $suggestion->description }}</p>
                            @if($suggestion->admin_note)
                                <p class="mt-2 rounded-xl bg-amber-500/10 px-3 py-2 text-xs text-amber-700 dark:text-amber-300">
                                    <strong>Admin note:</strong> {{ $suggestion->admin_note }}
                                </p>
                            @endif
                            <p class="text-xs text-slate-400">Suggested by {{ $suggestion->user->name }} &middot; {{ $suggestion->created_at->diffForHumans() }}</p>
                        </div>

                        <form method="POST" action="{{ route('student.suggestions.vote', $suggestion) }}">
                            @csrf
                            <x-button type="submit" :variant="$suggestion->user_has_voted ? 'primary' : 'secondary'" size="sm">
                                <span>&#9650; {{ $suggestion->votes_count }}</span>
                            </x-button>
                        </form>
                    </div>
                </x-card>
            @empty
                <x-empty-state title="No suggestions yet" description="Be the first to suggest a new course!" icon="lightbulb">
                    <x-button :href="route('student.suggestions.create')">Suggest a Course</x-button>
                </x-empty-state>
            @endforelse
        </div>

        <x-pagination :paginator="$suggestions" />
    </div>
@endsection
