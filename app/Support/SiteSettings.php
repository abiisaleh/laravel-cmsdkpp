<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Merapikan `footer` (GeneralSetting::toArray() dari PortalSharedData) untuk tampilan publik:
 * format telepon, jam layanan, tautan yang valid, dan URL logo. Nilai kosong menjadi null
 * agar Blade bisa memakai teks cadangan.
 */
class SiteSettings
{
    /**
     * @param  array<string, mixed>  $footer
     * @return array{
     *     address: ?string,
     *     phone: ?string,
     *     phone_href: ?string,
     *     email: ?string,
     *     hours: ?string,
     *     links: list<array{label: string, url: string}>,
     *     logo_url: ?string,
     * }
     */
    public static function fromArray(array $footer): array
    {
        // Admin mengisi nomor tanpa awalan; form menampilkan prefiks +62.
        $phone = preg_replace('/\D+/', '', (string) ($footer['phone'] ?? ''));
        $phone = ltrim(str_starts_with($phone, '62') ? substr($phone, 2) : $phone, '0');

        $openAt = $footer['open_at'] ?? null;
        $closeAt = $footer['close_at'] ?? null;
        $hours = collect([
            filled($footer['day_of_week'] ?? null) ? trim($footer['day_of_week']) : null,
            filled($openAt) && filled($closeAt)
                ? str_replace(':', '.', $openAt).'–'.str_replace(':', '.', $closeAt).' WIT'
                : null,
        ])->filter()->join(', ');

        $logo = $footer['logo'] ?? null;

        return [
            'address' => filled($footer['address'] ?? null) ? trim($footer['address']) : null,
            'phone' => $phone !== '' ? '+62 '.$phone : null,
            'phone_href' => $phone !== '' ? 'tel:+62'.$phone : null,
            'email' => filled($footer['email'] ?? null) ? trim($footer['email']) : null,
            'hours' => $hours !== '' ? $hours : null,
            'links' => collect($footer['links'] ?? [])
                ->filter(fn ($link) => filled($link['label'] ?? null) && filter_var($link['url'] ?? null, FILTER_VALIDATE_URL))
                ->map(fn ($link) => ['label' => $link['label'], 'url' => $link['url']])
                ->values()
                ->all(),
            'logo_url' => filled($logo) && Storage::disk('public')->exists($logo)
                ? Storage::disk('public')->url($logo)
                : null,
        ];
    }
}
