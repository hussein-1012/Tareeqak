@props([
    'value' => 0,
    'showLabel' => true,
])

@php
    $percent = max(0, min(100, (int) round((float) $value)));
@endphp

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @if($showLabel)
        <div class="flex items-center justify-between text-xs font-semibold">
            <span class="text-slate-600 dark:text-slate-400">Progress</span>
            <span class="text-violet-600 dark:text-violet-400">{{ $percent }}%</span>
        </div>
    @endif
    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-white/10">
        <div
            class="h-full rounded-full tareeqak-gradient-bg-full transition-all duration-700 ease-out"
            style="width: {{ $percent }}%"
            role="progressbar"
            aria-valuenow="{{ $percent }}"
            aria-valuemin="0"
            aria-valuemax="100"
        ></div>
    </div>
</div>
