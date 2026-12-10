<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Flyer;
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

<<<<<<< HEAD
=======
        // Flyer beranda (tabel `flyers`); sementara berisi data dummy dari FlyerSeeder sampai admin menginputnya.
        $setting = app(\App\Settings\GeneralSetting::class);

        $flyers = collect($setting->flayer ?? [])
            ->filter()
            ->values();

>>>>>>> upstream/main
        return view('pages.home', [
            'posts' => $posts,
            'documents' => $documents,
            'galleries' => $galleries,
            'flyers' => $this->flyers(),
        ]);
    }

    /**
     * Flyer beranda: gambar dari menu Pengaturan admin (setting `general.flayer`) tampil paling depan,
     * disusul flyer terbit dari tabel `flyers` bila kelak diisi admin.
     *
     * @return Collection<int, array{url: string, preview_url: string, link: string, alt: string, width: ?int, height: ?int, is_landscape: bool}>
     */
    private function flyers(): Collection
    {
        $tableFlyers = Flyer::query()
            ->published()
            ->ordered()
            ->with('media')
            ->limit(6)
            ->get()
            ->map(function (Flyer $flyer): ?array {
                $image = $flyer->getFirstMedia(Flyer::IMAGE_COLLECTION);

                if (! $image) {
                    return null;
                }

                $size = $flyer->imageDimensions();

                return [
                    'url' => $image->getUrl(),
                    'preview_url' => $image->getUrl('preview'),
                    'link' => $flyer->link ?: $image->getUrl(),
                    'alt' => $flyer->altText(),
                    'width' => $size['width'] ?? null,
                    'height' => $size['height'] ?? null,
                    'is_landscape' => $flyer->isLandscape(),
                ];
            })
            ->filter();

        return collect([$this->settingsFlyer()])
            ->filter()
            ->concat($tableFlyers)
            ->values();
    }

    /**
     * @return array{url: string, preview_url: string, link: string, alt: string, width: ?int, height: ?int, is_landscape: bool}|null
     */
    private function settingsFlyer(): ?array
    {
        try {
            $path = app(GeneralSetting::class)->flayer;
        } catch (Throwable) {
            return null;
        }

        $path = is_array($path) ? Arr::first($path) : $path;

        if (blank($path) || ! Storage::disk('public')->exists($path)) {
            return null;
        }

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
    }
}
