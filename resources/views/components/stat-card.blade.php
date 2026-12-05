@props(['label', 'value', 'detail'])

<article class="rounded-lg border border-slate-200 bg-white p-5 shadow-xs">
    <p class="text-sm font-medium text-muted">{{ $label }}</p>
    <p class="mt-2 font-heading text-3xl font-bold tabular-nums text-forest-emerald">{{ $value }}</p>
    <p class="mt-2 text-sm leading-6 text-muted">{{ $detail }}</p>
</article>
