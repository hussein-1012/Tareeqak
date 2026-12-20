@extends('layouts.app')

@section('title', $course->title.' — Learning')
@section('page-title', $course->title)

@section('content')
    <div class="space-y-6">
        <x-card>
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <x-badge :color="$enrollment->status->color()">{{ $enrollment->status->label() }}</x-badge>
                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ count($completedLessonIds) }} of {{ $course->lessons->count() }} lessons completed</span>
                    </div>
                    <div class="mt-3 max-w-md">
                        <x-progress-bar :value="$progressPercent" />
                    </div>
                </div>
                <x-button :href="route('courses.show', $course->slug)" variant="secondary" size="sm">Course Details</x-button>
            </div>
        </x-card>

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Lesson List --}}
            <x-card class="h-fit">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Lessons</h2>
                <ul class="mt-4 space-y-2">
                    @forelse($course->lessons as $lesson)
                        @php
                            $isDone = in_array($lesson->id, $completedLessonIds, true);
                            $isCurrent = $activeLesson && $activeLesson->id === $lesson->id;
                        @endphp
                        <li>
                            <a href="{{ route('student.learn', ['course' => $course->slug, 'lesson' => $lesson->id]) }}"
                               class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-sm transition {{ $isCurrent ? 'tareeqak-gradient-bg text-white font-semibold' : 'hover:bg-slate-100 dark:hover:bg-white/[0.06] text-slate-700 dark:text-slate-200' }}">
                                <span class="truncate">{{ $lesson->position }}. {{ $lesson->title }}</span>
                                @if($isDone)
                                    <x-icon name="check-circle" class="h-4 w-4 shrink-0 {{ $isCurrent ? 'text-white' : 'text-emerald-500' }}" />
                                @endif
                            </a>
                        </li>
                    @empty
                        <li class="text-xs text-slate-500">No lessons available yet.</li>
                    @endforelse
                </ul>
            </x-card>

            {{-- Active Lesson & Review --}}
            <div class="space-y-6 lg:col-span-2">
                @if($activeLesson)
                    <x-card>
                        @php $activeDone = in_array($activeLesson->id, $completedLessonIds, true); @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">{{ $activeLesson->title }}</h2>
                            @if($activeDone)
                                <x-badge color="emerald">Completed</x-badge>
                            @else
                                <form method="POST" action="{{ route('student.lessons.complete', $activeLesson) }}">
                                    @csrf
                                    <x-button type="submit" variant="success" size="sm">Mark as Complete</x-button>
                                </form>
                            @endif
                        </div>

                        @if($activeLesson->description)
                            <div class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ $activeLesson->description }}
                            </div>
                        @endif

                        <div class="mt-6 flex flex-wrap gap-3">
                            @if($activeLesson->url)
                                <x-button :href="$activeLesson->url" target="_blank" rel="noopener noreferrer" variant="secondary" size="sm">
                                    Open External Resource
                                </x-button>
                            @endif
                            @if($activeLesson->fileUrl())
                                <x-button :href="$activeLesson->fileUrl()" target="_blank" variant="secondary" size="sm">
                                    Download Lesson Material
                                </x-button>
                            @endif
                        </div>
                    </x-card>
                @endif

                {{-- Course Review --}}
                <x-card>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $myReview ? 'Update Your Review' : 'Leave a Review' }}</h3>
                    <form method="POST" action="{{ route('student.reviews.store', $course) }}" class="mt-4 space-y-4">
                        @csrf
                        <x-select
                            label="Rating"
                            name="rating"
                            :selected="$myReview?->rating ?? 5"
                            :options="[5 => '5 Stars - Excellent', 4 => '4 Stars - Very Good', 3 => '3 Stars - Good', 2 => '2 Stars - Fair', 1 => '1 Star - Poor']"
                            required
                        />
                        <x-textarea label="Comment (optional)" name="comment" :value="$myReview?->comment" rows="3" placeholder="Share your experience with this course..." />
                        <div class="flex justify-end">
                            <x-button type="submit" size="sm">Save Review</x-button>
                        </div>
                    </form>
                </x-card>

                @if($course->announcements->isNotEmpty())
                    <x-card>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Course Announcements</h3>
                        <div class="mt-4 space-y-3">
                            @foreach($course->announcements as $announcement)
                                <div class="rounded-xl border border-slate-200/70 p-4 dark:border-white/10">
                                    <div class="flex items-center justify-between text-xs text-slate-400">
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</span>
                                        <span>{{ $announcement->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $announcement->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                @endif
            </div>
        </div>
    </div>
@endsection
