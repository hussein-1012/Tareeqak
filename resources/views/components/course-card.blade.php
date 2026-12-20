@props(['course'])

<x-card hover padding="p-0" class="reveal flex h-full flex-col overflow-hidden">
    <a href="{{ route('courses.show', $course->slug) }}" class="block overflow-hidden">
        @if($course->thumbnailUrl())
            <img
                src="{{ $course->thumbnailUrl() }}"
                alt="{{ $course->title }}"
                loading="lazy"
                width="640"
                height="360"
                class="h-44 w-full object-cover transition-transform duration-500 hover:scale-105"
            >
        @else
            <div class="flex h-44 w-full items-center justify-center tareeqak-gradient-bg-full opacity-90">
                <x-icon name="academic" class="h-12 w-12 text-white/80" />
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2">
            @if($course->category)
                <x-badge color="purple">{{ $course->category->name }}</x-badge>
            @endif
            <x-badge :color="$course->level->color()">{{ $course->level->label() }}</x-badge>
        </div>

        <a href="{{ route('courses.show', $course->slug) }}" class="mt-3 block text-lg font-bold text-slate-900 hover:text-violet-600 dark:text-white dark:hover:text-violet-400">
            {{ $course->title }}
        </a>

        <p class="mt-1.5 line-clamp-2 text-sm text-slate-600 dark:text-slate-400">
            {{ $course->summary }}
        </p>

        @if($course->approvedInstructors->isNotEmpty())
            <p class="mt-3 text-xs font-medium text-slate-500 dark:text-slate-400">
                By {{ $course->approvedInstructors->pluck('name')->join(', ') }}
            </p>
        @endif

        <div class="mt-auto flex items-center justify-between border-t border-slate-200/70 pt-4 text-xs dark:border-white/10">
            <x-rating :value="$course->reviews_avg_rating ?? 0" :count="$course->reviews_count ?? null" />
            <span class="font-medium text-slate-500 dark:text-slate-400">
                {{ $course->active_enrollments_count ?? 0 }} students
            </span>
        </div>
    </div>
</x-card>
