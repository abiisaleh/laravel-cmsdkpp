<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/** Album foto kegiatan; satu album berisi banyak foto pada koleksi `gallery-images`. */
class Gallery extends Model implements HasMedia
{
    use InteractsWithMedia;

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'date',
    ];

    /** Album yang tanggal terbitnya sudah tiba; tanpa tanggal berarti draf. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->whereDate('published_at', '<=', today());
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('gallery-images')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->registerMediaConversions(function (Media $media): void {
                $this
                    ->addMediaConversion('preview')
                    ->width(640)
                    ->height(480)
                    ->nonQueued();
            });
    }
}
