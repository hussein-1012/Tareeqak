@props([
    'title' => 'Nothing here yet',
    'description' => null,
    'icon' => 'inbox',
])

<x-card class="text-center py-12">
    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/10 text-violet-600 dark:text-violet-400">
        <x-icon :name="$icon" class="h-7 w-7" />
    </div>
    <h3 class="mt-4 text-base font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
    @if($description)
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
    @endif
    @if($slot->isNotEmpty())
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</x-card>
