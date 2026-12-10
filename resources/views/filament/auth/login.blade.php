<div class="fi-custom-login">
    <aside class="fi-custom-login-aside">
        <div class="fi-custom-login-brand">
            <img 
                src="{{ asset('images/logo-kota-jayapura.png') }}" 
                alt="Logo Kota Jayapura" 
                style="height: 2.75rem; width: 2.75rem; object-fit: contain; flex-shrink: 0;"
            />
            <div class="fi-custom-login-brand-name">
                <strong>Dinas Ketahanan Pangan<br>dan Pertanian</strong>
                <span>Kota Jayapura</span>
            </div>
        </div>

        <div class="fi-custom-login-intro">
            <h1>Sistem Informasi<br>Manajemen DKPP</h1>
            <p>Akses terbatas untuk pegawai dan administrator. Seluruh aktivitas dalam sistem ini tercatat dan dipantau.</p>
        </div>

        <p class="fi-custom-login-aside-footer">Portal administrasi internal DKPP</p>
    </aside>

    <section class="fi-custom-login-content" aria-labelledby="fi-custom-login-heading">
        <header class="fi-custom-login-heading">
            @if (filled($this->userUndertakingMultiFactorAuthentication))
                <h2 id="fi-custom-login-heading">{{ $this->getHeading() }}</h2>
                <p>{{ $this->getSubheading() }}</p>
            @else
                <h2 id="fi-custom-login-heading">Masuk ke sistem</h2>
                <p>Gunakan alamat email dan kata sandi yang telah terdaftar.</p>

                @if (filled($this->getSubheading()))
                    <div class="fi-custom-login-registration">{{ $this->getSubheading() }}</div>
                @endif
            @endif
        </header>

        <div class="fi-custom-login-form">
            {{ $this->content }}
        </div>

        <footer class="fi-custom-login-footer">
            <p>Jika mengalami kendala akses, hubungi administrator sistem.</p>
            <p>&copy; {{ now()->year }} Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.</p>
        </footer>
    </section>
</div>