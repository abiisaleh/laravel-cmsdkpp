<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add(
            'general.flayer',
            fn (?string $current) => $current ? [$current] : []
        );
        $this->migrator->add('general.address', 'Jl. Sentani Kotaraja, Vim, Kec. Abepura, Kota Jayapura, Papua 99225');
        $this->migrator->add('general.phone', '215251234');
        $this->migrator->add('general.email', 'info@dkpp.go.id');
        $this->migrator->add('general.day_of_week', 'senin-jumat');
        $this->migrator->add('general.open_at', '08:00');
        $this->migrator->add('general.close_at', '17:00');
        $this->migrator->add('general.links', [
            [
                'label' => 'facebook',
                'url' => 'https://www.facebook.com/dkpp.go.id',
            ],
            [
                'label' => 'twitter',
                'url' => 'https://twitter.com/dkpp_go_id',
            ],
            [
                'label' => 'instagram',
                'url' => 'https://www.instagram.com/dkpp.go.id/',
            ],
        ]);
        $this->migrator->add('general.maps', '');

        $this->migrator->add('general.hero_title', 'Menjaga pangan, menumbuhkan masa depan.');
        $this->migrator->add('general.hero_subtitle', 'Portal Dinas Ketahanan Pangan dan Pertanian Kota Jayapura—ruang informasi untuk mengenal layanan, program, dan data pangan serta pertanian daerah.');
        $this->migrator->add('general.mayor_name', 'Dr. Abisai Rollo, S.H., M.H.');
        $this->migrator->add('general.mayor_photo', 'images/pejabat/walikota.jpg');
        $this->migrator->add('general.vice_mayor_name', 'Dr. Ir. H. Rustan Saru, M.M.');
        $this->migrator->add('general.vice_mayor_photo', 'images/pejabat/wakil-walikota.jpg');
        $this->migrator->add('general.hero_banners', [
            'images/hero-background.jfif',
            'images/hero-jembatan-merah.jpg',
        ]);

        $this->migrator->add(
            'general.motto',
            '<p><em>&ldquo;Hen Tecahi Yo Onomi T&#39;mar Ni Hanased&rdquo;</em><br>Satu hati membangun kota untuk kemuliaan Tuhan</p>'
        );

    }
};
