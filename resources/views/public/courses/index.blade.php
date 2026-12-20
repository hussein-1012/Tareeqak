@extends('layouts.public')

@section('title', 'Course Catalog — Tareeqak')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Course Catalog</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Discover your next skill from our published courses.</p>
        </div>

        {{-- Filters --}}
        <x-card class="mb-8">
            <form method="GET" action="{{ route('courses.index') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <x-input label="Search" name="search" :value="$search" placeholder="Search by course title..." />
                </div>

                <x-select
                    label="Category"
                    name="category"
                    :selected="$categorySlug"
                    placeholder="All categories"
                    :options="$categories->pluck('name', 'slug')->all()"
                />

                <x-select
                    label="Level"
                    name="level"
                    :selected="$level"
                    placeholder="All levels"
                    :options="collect($levels)->mapWithKeys(fn($l) => [$l->value => $l->label()])->all()"
                />

                <div class="flex items-end gap-2">
                    <div class="flex-1">
                        <x-select
                            label="Sort"
                            name="sort"
                            :selected="$sort"
                            :options="['newest' => 'Newest', 'popular' => 'Most Popular', 'rated' => 'Top Rated']"
                        />
                    </div>
                    <x-button type="submit" class="h-[42px]">Filter</x-button>
                </div>
            </form>
        </x-card>

        @if($courses->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($courses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>

            <x-pagination :paginator="$courses" />
        @else
            <x-empty-state title="No matching courses" description="Try clearing your search or choosing another category." icon="book">
                <x-button :href="route('courses.index')" variant="secondary">Reset Filters</x-button>
            </x-empty-state>
        @endif
    </div>
@endsection
