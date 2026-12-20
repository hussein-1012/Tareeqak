@props([
    'label',
    'value',
    'icon' => 'sparkles',
    'accent' => 'violet',
    'countUp' => true,
])

@php
    $accents = [
        'violet' => 'from-violet-500/20 to-fuchsia-500/10 text-violet-600 dark:text-violet-400',
        'blue' => 'from-blue-500/20 to-indigo-500/10 text-blue-600 dark:text-blue-400',
        'emerald' => 'from-emerald-500/20 to-teal-500/10 text-emerald-600 dark:text-emerald-400',
        'amber' => 'from-amber-500/20 to-orange-500/10 text-amber-600 dark:text-amber-400',
        'rose' => 'from-rose-500/20 to-pink-500/10 text-rose-600 dark:text-rose-400',
    ];
    $iconClass = $accents[$accent] ?? $accents['violet'];
@endphp

<x-card hover class="reveal">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white"
               @if($countUp && is_numeric($value)) data-count-up="{{ $value }}" @endif>
                {{ is_numeric($value) ? number_format((float) $value) : $value }}
            </p>
        </div>
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $iconClass }}">
            <x-icon :name="$icon" class="h-6 w-6" />
        </div>
    </div>
</x-card>
