@extends('layouts.public')

@section('title', $course->title.' — Tareeqak')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            {{-- Main Column --}}
            <div class="space-y-8 lg:col-span-2">
                <x-card>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($course->category)
                            <x-badge color="purple">{{ $course->category->name }}</x-badge>
                        @endif
                        <x-badge :color="$course->level->color()">{{ $course->level->label() }}</x-badge>
                    </div>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $course->title }}</h1>
                    <p class="mt-3 text-base text-slate-600 dark:text-slate-300">{{ $course->summary }}</p>

                    <div class="mt-5 flex flex-wrap items-center gap-5 text-sm text-slate-500 dark:text-slate-400">
                        <x-rating :value="$course->reviews_avg_rating ?? 0" :count="$course->reviews_count" />
                        <span>{{ $course->active_enrollments_count }} students enrolled</span>
                        @if($course->starts_at)
                            <span>Starts {{ $course->starts_at->format('M d, Y') }}</span>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-slate-200/70 pt-6 dark:border-white/10">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">About this course</h2>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $course->description }}</div>
                    </div>
                </x-card>

                {{-- Lessons Outline --}}
                <x-card>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Course Curriculum ({{ $course->lessons->count() }} lessons)</h2>
                    @if($course->lessons->isNotEmpty())
                        <ol class="mt-4 divide-y divide-slate-200/70 dark:divide-white/10">
                            @foreach($course->lessons as $lesson)
                                <li class="flex items-center justify-between py-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-500/10 text-xs font-bold text-violet-600 dark:text-violet-400">
                                            {{ $lesson->position }}
                                        </span>
                                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $lesson->title }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">{{ $enrollment ? 'Unlocked' : 'Enrol to view' }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">Lessons will be added soon.</p>
                    @endif
                </x-card>

                {{-- Instructors --}}
                @if($course->approvedInstructors->isNotEmpty())
                    <x-card>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Instructors</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach($course->approvedInstructors as $instructor)
                                <div class="flex items-start gap-3 rounded-xl border border-slate-200/70 p-4 dark:border-white/10">
                                    <x-avatar :user="$instructor" size="lg" />
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $instructor->name }}</p>
                                        @if($instructor->headline)
                                            <p class="text-xs font-semibold text-violet-600 dark:text-violet-400">{{ $instructor->headline }}</p>
                                        @endif
                                        @if($instructor->bio)
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $instructor->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                @endif

                {{-- Reviews --}}
                <x-card>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Student Reviews ({{ $course->reviews_count }})</h2>
                    <div class="mt-4 space-y-4">
                        @forelse($course->reviews as $review)
                            <div class="rounded-xl border border-slate-200/70 p-4 dark:border-white/10">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <x-avatar :user="$review->user" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $review->user->name }}</span>
                                    </div>
                                    <x-rating :value="$review->rating" />
                                </div>
                                @if($review->comment)
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 dark:text-slate-400">No reviews yet.</p>
                        @endforelse
                    </div>
                </x-card>
            </div>

            {{-- Sidebar Card --}}
            <div class="space-y-6">
                <x-card class="sticky top-24">
                    @if($course->thumbnailUrl())
                        <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}" loading="lazy" width="640" height="360" class="mb-5 h-44 w-full rounded-xl object-cover">
                    @endif

                    @php $seats = $course->remainingSeats(); @endphp
                    <div class="mb-4 flex items-center justify-between text-sm">
                        <span class="text-slate-500 dark:text-slate-400">Availability</span>
                        @if($seats === null)
                            <x-badge color="emerald">Open Seats</x-badge>
                        @elseif($seats === 0)
                            <x-badge color="rose">Full</x-badge>
                        @else
                            <x-badge color="blue">{{ $seats }} seats left</x-badge>
                        @endif
                    </div>

                    @guest
                        <x-button :href="route('login')" class="w-full" size="lg">Log in to Enrol</x-button>
                    @else
                        @if(auth()->user()->isStudent())
                            @if($enrollment)
                                <x-button :href="route('student.learn', $course)" class="w-full" size="lg">Continue Learning</x-button>
                            @elseif($course->isFull())
                                <x-button disabled class="w-full" size="lg">Course Full</x-button>
                            @else
                                <form method="POST" action="{{ route('student.enroll', $course) }}">
                                    @csrf
                                    <x-button type="submit" class="w-full" size="lg">Enrol Now</x-button>
                                </form>
                            @endif
                        @else
                            <p class="text-center text-xs text-slate-500 dark:text-slate-400">Only student accounts can enrol in courses.</p>
                        @endif
                    @endguest
                </x-card>
            </div>
        </div>
    </div>
@endsection
