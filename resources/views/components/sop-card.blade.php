@props(['number', 'title', 'description'])

<article data-animate="card" class="rounded-lg bg-sand p-5">
    <span class="font-editorial tabular-nums text-sm text-leaf">{{ $number }}</span>
    <h2 class="mt-3 text-base font-bold text-forest-emerald">{{ $title }}</h2>
    <p class="mt-3 text-xs leading-5 text-charcoal/65">{{ $description }}</p>
</article>
