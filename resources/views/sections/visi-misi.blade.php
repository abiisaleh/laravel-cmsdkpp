<section aria-labelledby="visi-misi-title" class="bg-sand py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-leaf">Arah strategis 2025–2029</p>
            <h1 id="visi-misi-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Visi, misi, dan tujuan strategis</h1>
        </div>

        <article data-animate="card" class="mt-8 rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
            <p class="text-sm font-semibold text-leaf">Visi OPD</p>
            <h2 data-animate="word-reveal" class="mt-3 max-w-4xl font-editorial text-2xl leading-9 text-forest-emerald sm:text-3xl">“{{ $profile['vision'] }}”</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ($profile['vision_meanings'] as $meaning)
                    <div class="border-t border-forest-emerald/15 pt-4">
                        <h3 class="font-bold text-forest-emerald">{{ $meaning['term'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-charcoal/70">{{ $meaning['meaning'] }}</p>
                    </div>
                @endforeach
            </div>
        </article>

        <div data-animate="card-group" class="mt-6 grid gap-6 lg:grid-cols-2">
            <article data-animate="card" class="border-t-2 border-forest-emerald bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm font-semibold text-leaf">Prioritas kerja</p>
                <h2 data-animate="word-reveal" class="mt-3 text-xl font-bold text-forest-emerald">Misi</h2>
                <ol class="mt-4 space-y-3 text-sm leading-6 text-charcoal/75">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex gap-3">
                            <span class="font-bold tabular-nums text-leaf">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </article>

            <article data-animate="card" class="border-t-2 border-leaf bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm font-semibold text-leaf">Tujuan strategis</p>
                <h2 data-animate="word-reveal" class="mt-3 text-xl font-bold text-forest-emerald">Arah tujuan DKPP</h2>
                <p class="mt-4 text-sm leading-7 text-charcoal/75">{{ $profile['strategic_objective'] }}</p>
            </article>
        </div>

        <article data-animate="card" class="mt-6 border border-forest-emerald/10 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-sm font-semibold text-leaf">Sasaran strategis</p>
            <h2 data-animate="word-reveal" class="mt-3 text-xl font-bold text-forest-emerald">Hasil yang dituju</h2>
            <ol class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($profile['strategic_goals'] as $goal)
                    <li class="flex gap-3 rounded-md bg-sand p-4 text-sm leading-6 text-charcoal/75">
                        <span class="font-bold tabular-nums text-forest-emerald">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $goal }}</span>
                    </li>
                @endforeach
            </ol>
        </article>
    </div>
</section>
