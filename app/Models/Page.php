<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    /**
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'date',
    ];

    /** Halaman yang tanggal terbitnya sudah tiba; tanpa tanggal berarti draf. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->whereDate('published_at', '<=', today());
    }

    /** @return BelongsTo<PageCategory, $this> */
    public function pageCategory(): BelongsTo
    {
        return $this->belongsTo(PageCategory::class, 'page_category_id');
    }
}
