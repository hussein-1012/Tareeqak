@extends('layouts.public')

@section('title', 'Tareeqak — Find Your Way To Learn')

@section('content')
    {{-- Hero --}}
    <section class="relative mx-auto max-w-5xl px-4 pb-20 pt-14 text-center sm:px-6 lg:px-8 lg:pt-24">
        <div class="reveal inline-flex items-center gap-2 rounded-full border border-violet-500/25 bg-violet-500/10 px-4 py-1.5 text-xs font-semibold text-violet-700 dark:text-violet-300">
            <x-icon name="sparkles" class="h-3.5 w-3.5" />
            <span>Your path to structured learning</span>
        </div>

        <h1 class="reveal mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl lg:text-7xl dark:text-white" data-delay="80">
            Find Your <span class="tareeqak-gradient-text">Way To Learn</span>
        </h1>

        <p class="reveal mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-[#94a3b8]" data-delay="140">
            Explore curated courses taught by approved instructors, track every lesson you complete, and request new topics you want to master.
        </p>

        <div class="reveal mt-9 flex flex-wrap items-center justify-center gap-4" data-delay="200">
            <x-button :href="route('courses.index')" size="lg">
                <span>Explore Courses</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            @guest
                <x-button :href="route('register')" variant="secondary" size="lg">Join Tareeqak</x-button>
            @endguest
        </div>

        {{-- 3 Real Database Stats --}}
        <div class="mx-auto mt-14 grid max-w-3xl gap-4 sm:grid-cols-3">
            <x-stat-card label="Active Students" :value="$stats['students']" icon="users" accent="blue" />
            <x-stat-card label="Instructors" :value="$stats['instructors']" icon="academic" accent="violet" />
            <x-stat-card label="Published Courses" :value="$stats['courses']" icon="book" accent="emerald" />
        </div>
    </section>

    {{-- Featured Courses --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">Popular Courses</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Hand-picked courses with active communities.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-violet-600 hover:underline dark:text-violet-400">
                View all &rarr;
            </a>
        </div>

        @if($featuredCourses->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredCourses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
        @else
            <x-empty-state title="No published courses yet" description="Check back soon as instructors publish new courses." icon="book" />
        @endif
    </section>

    {{-- How It Works --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">How Tareeqak Works</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Three simple steps from discovery to mastery.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                ['step' => '01', 'title' => 'Browse & Enrol', 'desc' => 'Filter published courses by category and skill level, then claim your seat in one click.'],
                ['step' => '02', 'title' => 'Learn Step by Step', 'desc' => 'Work through structured lessons and mark each one complete to watch your progress grow.'],
                ['step' => '03', 'title' => 'Review & Suggest', 'desc' => 'Share honest ratings for your courses and upvote new course ideas for the community.'],
            ] as $item)
                <x-card hover class="reveal">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl tareeqak-gradient-bg text-sm font-extrabold text-white">{{ $item['step'] }}</span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $item['desc'] }}</p>
                </x-card>
            @endforeach
        </div>
    </section>

    {{-- Categories --}}
    @if($categories->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <h2 class="mb-6 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Explore Categories</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($categories as $category)
                    <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="glass-card glass-card-hover block p-5">
                        <p class="font-bold text-slate-900 dark:text-white">{{ $category->name }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $category->courses_count }} courses</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
