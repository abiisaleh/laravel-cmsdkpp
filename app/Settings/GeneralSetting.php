<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSetting extends Settings
{
    public ?array $flayer = [];

    // Pengaturan Dinamis Beranda
    public ?string $hero_title = null;

    public ?string $hero_subtitle = null;

    public ?string $mayor_name = null;

    public ?string $mayor_photo = null;

    public ?string $vice_mayor_name = null;

    public ?string $vice_mayor_photo = null;

    public ?array $hero_banners = [];

    public ?string $motto = null;

    // Pengaturan Umum Lainnya
    public string $address;

    public string $phone;

    public string $email;

    public string $day_of_week;

    public string $open_at;

    public string $close_at;

    public array $links;

    public static function group(): string
    {
        return 'general';
    }
}