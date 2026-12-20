<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-slate-200/80 text-left text-sm dark:divide-white/10']) }}>
            @isset($head)
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    {{ $head }}
                </thead>
            @endisset
            <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.06]">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
