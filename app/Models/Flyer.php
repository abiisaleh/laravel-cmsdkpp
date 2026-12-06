<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Flyer pengumuman di beranda: satu gambar per flyer, diunggah admin. Gambar boleh
 * landscape atau portrait dan selalu tampil utuh (tidak dipotong).
 */
class Flyer extends Model implements HasMedia
{
    use InteractsWithMedia;

    public const IMAGE_COLLECTION = 'flyer-image';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'date',
        'sort_order' => 'integer',
    ];

    /** Flyer yang tanggal terbitnya sudah tiba; tanpa tanggal berarti draf. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->whereDate('published_at', '<=', today());
    }

    /** Urutan tampil: angka urutan kecil lebih dulu, lalu yang terbit paling baru. */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Teks alternatif gambar; judul boleh kosong karena admin cukup mengunggah gambar. */
    public function altText(): string
    {
        return filled($this->title) ? $this->title : 'Flyer pengumuman DKPP Kota Jayapura';
    }

    /**
     * Lebar dan tinggi asli gambar flyer, disimpan di custom property media setelah dibaca
     * pertama kali agar file tidak perlu dibuka di setiap request.
     *
     * @return array{width: int, height: int}|null
     */
    public function imageDimensions(): ?array
    {
        $media = $this->getFirstMedia(self::IMAGE_COLLECTION);

        if (! $media) {
            return null;
        }

        if ($media->hasCustomProperty('width') && $media->hasCustomProperty('height')) {
            return ['width' => (int) $media->getCustomProperty('width'), 'height' => (int) $media->getCustomProperty('height')];
        }

        $size = @getimagesize($media->getPath());

        if (! $size || $size[0] < 1 || $size[1] < 1) {
            return null;
        }

        $media->setCustomProperty('width', $size[0])->setCustomProperty('height', $size[1])->save();

        return ['width' => $size[0], 'height' => $size[1]];
    }

    /** Gambar yang lebih lebar daripada tingginya. Tanpa ukuran dianggap portrait. */
    public function isLandscape(): bool
    {
        $size = $this->imageDimensions();

        return $size !== null && $size['width'] > $size['height'];
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection(self::IMAGE_COLLECTION)
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->registerMediaConversions(function (Media $media): void {
                // Diperkecil untuk beranda tanpa memotong: sisi terpanjang maksimal 1600 px, rasio asli tetap.
                $this
                    ->addMediaConversion('preview')
                    ->fit(Fit::Max, 1600, 1600)
                    ->nonQueued();
            });
    }
}
