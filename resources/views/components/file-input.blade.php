@props([
    'label' => null,
    'name',
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
            {{ $label }}
            @if($attributes->has('required'))
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="file"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-xl border border-dashed px-3.5 py-2.5 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-violet-700 hover:file:bg-violet-500/20 dark:text-slate-300 dark:file:bg-violet-500/20 dark:file:text-violet-300 '.($hasError ? 'border-rose-500 dark:border-rose-500' : 'border-slate-300 bg-slate-50/70 dark:border-white/15 dark:bg-white/[0.02]'),
        ]) }}
    >

    @if($hint && ! $hasError)
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
    @enderror
</div>
