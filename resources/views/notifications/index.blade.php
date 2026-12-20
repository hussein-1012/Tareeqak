@extends('layouts.app')

@section('title', 'Notifications — Tareeqak')
@section('page-title', 'Notifications')

@section('content')
    <div class="mx-auto max-w-4xl space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500 dark:text-slate-400">Stay up to date with course announcements and approvals.</p>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <x-button type="submit" variant="secondary" size="sm">Mark all as read</x-button>
            </form>
        </div>

        @forelse($notifications as $notification)
            <x-card class="{{ $notification->read_at ? 'opacity-70' : 'border-violet-500/30' }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900 dark:text-white">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                            @if(! $notification->read_at)
                                <x-badge color="purple">New</x-badge>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>

                    @if(! $notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <x-button type="submit" variant="ghost" size="sm">Mark read</x-button>
                        </form>
                    @endif
                </div>
            </x-card>
        @empty
            <x-empty-state title="No notifications" description="You're all caught up!" icon="bell" />
        @endforelse

        <x-pagination :paginator="$notifications" />
    </div>
@endsection
