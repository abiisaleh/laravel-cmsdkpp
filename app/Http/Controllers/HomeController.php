<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Gallery;
use App\Models\Post;
use App\Settings\GeneralSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::query()
            ->published()
            ->with(['postCategory', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $documents = Document::query()
            ->published()
            ->with(['documentCategory', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        // Tiga album terbit terbaru; tiap album tampil sebagai satu kartu dengan foto berganti.
        $galleries = Gallery::query()
            ->published()
            ->with('media')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('pages.home', [
            'posts' => $posts,
            'documents' => $documents,
            'galleries' => $galleries,
            'flyers' => $this->flyers(),
            'hero' => $this->hero(),
        ]);
    }

    /**
     * Isi banner beranda dari menu admin "Pengaturan → Beranda" (setting `general`). Kolom yang belum diisi
     * atau file yang sudah tidak ada memakai isi bawaan, sehingga banner tidak pernah kosong.
     *
     * @return array{title: string, subtitle: string, backgrounds: list<string>, officials: list<array{role: string, name: string, photo_url: string, has_photo: bool}>}
     */
    private function hero(): array
    {
        try {
            $settings = app(GeneralSetting::class);
        } catch (Throwable) {
            $settings = null;
        }

        $backgrounds = collect(Arr::wrap($settings?->hero_banners))
            ->map(fn ($path): ?string => is_string($path) ? $this->publicDiskUrl($path) : null)
            ->filter()
            ->values();

        $officials = collect([
            ['role' => 'Wali Kota Jayapura', 'name' => $settings?->mayor_name, 'photo' => $settings?->mayor_photo],
            ['role' => 'Wakil Wali Kota Jayapura', 'name' => $settings?->vice_mayor_name, 'photo' => $settings?->vice_mayor_photo],
        ])->map(function (array $official, int $index): array {
            $default = config("portal.officials.{$index}", []);
            $defaultPhoto = $default['photo'] ?? null;
            $photoUrl = $this->publicDiskUrl($official['photo'])
                ?? (filled($defaultPhoto) && is_file(public_path($defaultPhoto)) ? asset($defaultPhoto) : null);

            return [
                'role' => $official['role'],
                'name' => filled($official['name']) ? $official['name'] : ($default['name'] ?? ''),
                'photo_url' => $photoUrl ?? asset('images/pejabat/dummy-male.svg'),
                'has_photo' => $photoUrl !== null,
            ];
        })->filter(fn (array $official): bool => filled($official['name']))->values();

        return [
            'title' => filled($settings?->hero_title) ? $settings->hero_title : 'Menjaga pangan, menumbuhkan masa depan.',
            'subtitle' => filled($settings?->hero_subtitle)
                ? $settings->hero_subtitle
                : 'Portal Dinas Ketahanan Pangan dan Pertanian Kota Jayapura—ruang informasi untuk mengenal layanan, program, dan data pangan serta pertanian daerah.',
            'backgrounds' => $backgrounds->isNotEmpty()
                ? $backgrounds->all()
                : [asset('images/hero-background.jfif'), asset('images/hero-jembatan-merah.jpg')],
            'officials' => $officials->all(),
        ];
    }

    private function publicDiskUrl(?string $path): ?string
    {
        return filled($path) && Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : null;
    }

    /**
     * Flyer beranda dari menu admin "Flayer & Pengumuman" (setting `general.flayer`, berisi daftar path
     * di disk public, urut sesuai susunan admin). File yang sudah tidak ada dilewati.
     *
     * @return Collection<int, array{url: string, preview_url: string, link: string, alt: string, width: ?int, height: ?int, is_landscape: bool}>
     */
    private function flyers(): Collection
    {
        try {
            $paths = app(GeneralSetting::class)->flayer;
        } catch (Throwable) {
            return collect();
        }

        return collect(Arr::wrap($paths))
            ->filter(fn ($path): bool => is_string($path) && filled($path) && Storage::disk('public')->exists($path))
            ->map(function (string $path): array {
                $size = @getimagesize(Storage::disk('public')->path($path)) ?: null;
                $url = Storage::disk('public')->url($path);

                return [
                    'url' => $url,
                    'preview_url' => $url,
                    'link' => $url,
                    'alt' => 'Flyer pengumuman DKPP Kota Jayapura',
                    'width' => $size[0] ?? null,
                    'height' => $size[1] ?? null,
                    'is_landscape' => $size !== null && $size[0] >= $size[1],
                ];
            })
            ->values();
    }
}
