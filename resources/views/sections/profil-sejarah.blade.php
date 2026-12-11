<section aria-labelledby="profil-title" class="bg-sand py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-leaf">Mengenal DKPP</p>
            <h1 id="profil-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Profil dan kelembagaan</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">{{ $profile['name'] }}</p>
        </div>

        <div data-animate="card-group" class="mt-8 grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
            <article data-animate="card" class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                <p class="text-sm font-semibold text-leaf">Pimpinan dinas</p>
                <h2 data-animate="word-reveal" class="mt-3 text-xl font-bold text-forest-emerald">{{ $profile['head']['title'] }}</h2>
                <p class="mt-2 font-editorial text-lg leading-7 text-charcoal">{{ $profile['head']['name'] }}</p>
                <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-[auto_1fr]">
                    <dt class="font-semibold text-charcoal/60">Pangkat</dt>
                    <dd class="text-charcoal">{{ $profile['head']['rank'] }}</dd>
                    <dt class="font-semibold text-charcoal/60">NIP</dt>
                    <dd class="font-mono tabular-nums text-charcoal">{{ $profile['head']['nip'] }}</dd>
                </dl>
            </article>

            <article data-animate="card" class="border border-forest-emerald/10 bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm font-semibold text-leaf">Mandat instansi</p>
                <h2 data-animate="word-reveal" class="mt-3 text-xl font-bold text-forest-emerald">Tugas pokok</h2>
                <p class="mt-4 text-sm leading-7 text-charcoal/75">{{ $profile['duties'] }}</p>
                <h3 class="mt-6 text-sm font-bold text-forest-emerald">Dasar hukum</h3>
                <ul class="mt-3 space-y-2 text-sm leading-6 text-charcoal/70">
                    @foreach ($profile['legal_basis'] as $legalBasis)
                        <li class="flex gap-3">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                            <span>{{ $legalBasis }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        </div>

        <article data-animate="card" class="mt-6 border border-forest-emerald/10 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold text-leaf">Sumber daya manusia</p>
                    <h2 data-animate="word-reveal" class="mt-2 text-xl font-bold text-forest-emerald">Komposisi ASN</h2>
                </div>
                <p class="text-sm text-charcoal/60">{{ $profile['human_resources']['period'] }} · {{ $profile['human_resources']['total'] }} ASN</p>
            </div>
            <div data-animate="card-group" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($profile['human_resources']['education'] as $education)
                    <div data-animate="card" class="border border-forest-emerald/10 bg-sand p-4">
                        <p class="text-xs font-semibold text-charcoal/55">{{ $education['level'] }}</p>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-forest-emerald">{{ $education['count'] }}</p>
                        <p class="mt-1 text-xs text-charcoal/60">{{ $education['percentage'] }} dari ASN</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex flex-wrap gap-3">
                @foreach ($profile['human_resources']['functional_positions'] as $position)
                    <p class="rounded-md bg-sand px-4 py-3 text-sm text-charcoal">
                        <span class="font-bold tabular-nums text-forest-emerald">{{ $position['count'] }}</span>
                        {{ $position['title'] }}
                    </p>
                @endforeach
            </div>
        </article>
    </div>
</section>
