<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PetaSebaranDistrict extends Model
{
    protected $fillable = [
        'peta_sebaran_id',
        'slug',
        'name',
        'coordinates',
        'color',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'coordinates' => 'array',
        ];
    }

    public function petaSebaran(): BelongsTo
    {
        return $this->belongsTo(PetaSebaran::class);
    }

    public function productions(): HasMany
    {
        return $this->hasMany(PetaSebaranProduction::class)->orderBy('sort_order');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(PetaSebaranHighlight::class)->orderBy('sort_order');
    }
}
