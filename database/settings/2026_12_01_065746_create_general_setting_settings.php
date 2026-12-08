<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.flayer', null);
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
    }
};
