<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSetting extends Settings
{
    public ?string $flayer;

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
