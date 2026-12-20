<button
    type="button"
    x-data
    @click="$store.theme.toggle()"
    class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white/80 text-slate-700 transition hover:border-violet-400 hover:text-violet-600 dark:border-white/10 dark:bg-white/[0.05] dark:text-slate-200 dark:hover:border-violet-500/40 dark:hover:text-violet-300 cursor-pointer"
    aria-label="Toggle color theme"
>
    <x-icon name="sun" class="h-4 w-4 hidden dark:block" />
    <x-icon name="moon" class="h-4 w-4 block dark:hidden" />
</button>
