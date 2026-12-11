<section id="pengajuan-daring" aria-labelledby="layanan-title" class="bg-white py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-leaf">Melayani masyarakat</p>
            <h1 id="layanan-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Pengajuan layanan daring</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Ajukan permohonan layanan DKPP secara daring dan simpan nomor tiket untuk memantau statusnya.
            </p>
        </div>

        @if (session('ticket_number'))
            <div class="mt-8 flex flex-col gap-4 border-l-4 border-forest-emerald bg-sand p-5 sm:flex-row sm:items-center sm:justify-between" role="status" aria-live="polite">
                <div>
                    <p class="font-bold text-forest-emerald">Permohonan berhasil dicatat.</p>
                    <p class="mt-1 text-sm text-charcoal/70">Nomor tiket Anda: <strong class="select-all">{{ session('ticket_number') }}</strong></p>
                </div>
                <button
                    type="button"
                    data-ticket-open
                    data-ticket-number="{{ session('ticket_number') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-sm border border-forest-emerald px-4 py-2 text-sm font-bold text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus:ring-2 focus:ring-ochre"
                >
                    Lacak tiket
                </button>
            </div>
        @endif

        <div class="mt-10 grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">
            <div data-animate="card" class="bg-forest-emerald p-6 text-white sm:p-8">
                <p class="text-sm font-semibold text-leaf">Informasi pengajuan</p>
                <h3 class="mt-3 text-2xl font-extrabold">Satu tiket untuk memantau permohonan Anda.</h3>
                <p class="mt-4 text-sm leading-6 text-white/75">
                    Isikan kontak yang dapat dihubungi dan uraikan kebutuhan layanan dengan jelas. Nomor tiket dibuat otomatis setelah formulir valid.
                </p>
                <button
                    type="button"
                    data-ticket-open
                    class="mt-6 min-h-11 rounded-sm border border-white/40 px-4 py-2 text-sm font-bold text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-ochre"
                >
                    Lacak tiket yang sudah ada
                </button>
            </div>

            <form data-animate="card" action="{{ route('layanan.store') }}" method="POST" class="grid gap-5 border border-forest-emerald/10 bg-sand p-6 sm:grid-cols-2 sm:p-8">
                @csrf
                <div class="sm:col-span-2">
                    <h3 class="text-xl font-bold text-forest-emerald">Ajukan layanan</h3>
                    <p class="mt-1 text-sm text-charcoal/65">Kolom bertanda * wajib diisi.</p>
                </div>

                <div>
                    <label for="nama" class="mb-2 block text-sm font-semibold text-charcoal">Nama lengkap *</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" autocomplete="name" required maxlength="120" class="form-field">
                    @error('nama') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telepon" class="mb-2 block text-sm font-semibold text-charcoal">Nomor telepon *</label>
                    <input id="telepon" name="telepon" type="tel" value="{{ old('telepon') }}" autocomplete="tel" required maxlength="30" class="form-field">
                    @error('telepon') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-2 block text-sm font-semibold text-charcoal">Email (opsional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" class="form-field">
                    @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="jenis_layanan" class="mb-2 block text-sm font-semibold text-charcoal">Jenis layanan *</label>
                    <select id="jenis_layanan" name="jenis_layanan" required class="form-field">
                        <option value="">Pilih jenis layanan</option>
                        @foreach ($serviceTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('jenis_layanan') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('jenis_layanan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="uraian" class="mb-2 block text-sm font-semibold text-charcoal">Uraian kebutuhan *</label>
                    <textarea id="uraian" name="uraian" rows="4" required maxlength="5000" class="form-field">{{ old('uraian') }}</textarea>
                    @error('uraian') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="flex items-start gap-3 text-xs leading-5 text-charcoal/70">
                        <input type="checkbox" name="persetujuan" value="1" required @checked(old('persetujuan')) class="mt-1 h-4 w-4 accent-forest-emerald">
                        <span>Saya menyatakan informasi yang diberikan benar dan menyetujui penggunaannya untuk menindaklanjuti permohonan ini. *</span>
                    </label>
                    @error('persetujuan') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-sm bg-ochre px-5 py-3 text-sm font-bold text-white hover:bg-ochre/90 focus:outline-none focus:ring-2 focus:ring-forest-emerald focus:ring-offset-2">
                        Kirim permohonan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <dialog data-ticket-dialog aria-labelledby="ticket-dialog-title" class="w-[calc(100%-2rem)] max-w-lg rounded-sm border-0 bg-sand p-0 text-charcoal shadow-2xl backdrop:bg-charcoal/60">
        <div class="flex items-start justify-between gap-4 border-b border-forest-emerald/10 p-5 sm:p-6">
            <div>
                <p class="text-sm font-semibold text-leaf">Pelacakan</p>
                <h2 id="ticket-dialog-title" class="mt-2 text-xl font-extrabold text-forest-emerald">Lacak status tiket</h2>
            </div>
            <button type="button" data-ticket-close aria-label="Tutup dialog" class="rounded-sm px-3 py-1 text-2xl leading-none text-charcoal/60 hover:bg-forest-emerald/5 focus:outline-none focus:ring-2 focus:ring-ochre">&times;</button>
        </div>
        <div class="p-5 sm:p-6">
            <form action="{{ route('layanan.track') }}" method="POST" data-ticket-track-form>
                @csrf
                <label for="ticket-number" class="mb-2 block text-sm font-semibold">Nomor tiket</label>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input id="ticket-number" name="ticket_number" type="text" required maxlength="40" autocomplete="off" placeholder="DKPP-YYMMDD-..." class="form-field min-w-0 flex-1">
                    <button type="submit" data-ticket-submit class="min-h-11 rounded-sm bg-forest-emerald px-4 py-2 text-sm font-bold text-white hover:bg-forest-emerald/90 focus:outline-none focus:ring-2 focus:ring-ochre">
                        Lacak
                    </button>
                </div>
            </form>
            <div data-ticket-result role="status" aria-live="polite" class="mt-4 hidden border-l-2 border-leaf bg-white p-4 text-sm leading-6"></div>
        </div>
    </dialog>
</section>
