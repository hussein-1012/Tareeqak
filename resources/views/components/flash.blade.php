@php
    $types = [
        'success' => ['bg' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300', 'icon' => 'check-circle'],
        'error' => ['bg' => 'border-rose-500/30 bg-rose-500/10 text-rose-700 dark:text-rose-300', 'icon' => 'alert-circle'],
        'status' => ['bg' => 'border-violet-500/30 bg-violet-500/10 text-violet-700 dark:text-violet-300', 'icon' => 'sparkles'],
    ];
@endphp

@foreach($types as $key => $style)
    @if(session($key))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            role="alert"
            class="mb-6 flex items-center justify-between gap-3 rounded-2xl border px-4 py-3 text-sm font-medium backdrop-blur-md {{ $style['bg'] }}"
        >
            <div class="flex items-center gap-2.5">
                <x-icon :name="$style['icon']" class="h-5 w-5 shrink-0" />
                <span>{{ session($key) }}</span>
            </div>
            <button type="button" @click="show = false" class="rounded-lg p-1 opacity-70 hover:opacity-100" aria-label="Dismiss">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    @endif
@endforeach
