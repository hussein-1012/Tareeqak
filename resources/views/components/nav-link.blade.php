@props([
    'href',
    'active' => false,
    'icon' => 'sparkles',
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-all duration-150 '.($active
            ? 'tareeqak-gradient-bg text-white shadow-md shadow-violet-600/20'
            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/[0.06] dark:hover:text-white'),
    ]) }}
>
    <x-icon :name="$icon" class="h-4 w-4 shrink-0" />
    <span>{{ $slot }}</span>
</a>
