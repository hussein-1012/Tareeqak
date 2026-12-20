@extends('layouts.app')

@section('title', 'Course Suggestions — Admin')
@section('page-title', 'Suggestions Moderation')

@section('content')
    <div class="space-y-4">
        @forelse($suggestions as $suggestion)
            <x-card>
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge color="purple">{{ $suggestion->votes_count }} votes</x-badge>
                            <x-badge :color="$suggestion->status->color()">{{ $suggestion->status->label() }}</x-badge>
                            @if($suggestion->category)
                                <x-badge>{{ $suggestion->category->name }}</x-badge>
                            @endif
                        </div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $suggestion->title }}</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $suggestion->description }}</p>
                        <p class="text-xs text-slate-400">By {{ $suggestion->user->name }} &middot; {{ $suggestion->created_at->diffForHumans() }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($suggestion->status !== \App\Enums\SuggestionStatus::Converted)
                            <form method="POST" action="{{ route('admin.suggestions.convert', $suggestion) }}">
                                @csrf
                                <x-button type="submit" size="sm">Convert to Draft Course</x-button>
                            </form>
                        @endif

                        @if($suggestion->status === \App\Enums\SuggestionStatus::Pending)
                            <form method="POST" action="{{ route('admin.suggestions.approve', $suggestion) }}">
                                @csrf
                                @method('PATCH')
                                <x-button type="submit" size="sm" variant="success">Approve</x-button>
                            </form>

                            <x-button x-data size="sm" variant="danger" @click="$dispatch('open-modal', 'reject-{{ $suggestion->id }}')">Reject</x-button>

                            <x-modal name="reject-{{ $suggestion->id }}" title="Reject Suggestion">
                                <form method="POST" action="{{ route('admin.suggestions.reject', $suggestion) }}" class="space-y-4">
                                    @csrf
                                    @method('PATCH')
                                    <x-textarea label="Reason (optional)" name="admin_note" rows="3" placeholder="Explain why this suggestion was rejected..." />
                                    <div class="flex justify-end gap-2">
                                        <x-button variant="secondary" @click="$dispatch('close-modal', 'reject-{{ $suggestion->id }}')">Cancel</x-button>
                                        <x-button type="submit" variant="danger">Reject</x-button>
                                    </div>
                                </form>
                            </x-modal>
                        @endif
                    </div>
                </div>
            </x-card>
        @empty
            <x-empty-state title="No suggestions yet" description="Student course suggestions will appear here." icon="lightbulb" />
        @endforelse

        <x-pagination :paginator="$suggestions" />
    </div>
@endsection
