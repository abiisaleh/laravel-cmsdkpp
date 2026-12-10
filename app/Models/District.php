<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class District extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'latitude',
        'longitude',
        'color',
        'agricultural_land_area',
        'description',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'agricultural_land_area' => 'decimal:2',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getFormattedLandAreaAttribute(): string
    {
        $formatted = number_format((float) $this->agricultural_land_area, 2, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return "{$formatted} Ha";
    }

    public static function getTotalCityLandArea(): string
    {
        $total = (float) static::sum('agricultural_land_area');
        $formatted = rtrim(rtrim(number_format($total, 2, ',', '.'), '0'), ',');

        return "{$formatted} Ha";
    }

    public function getHighlights(): Collection
    {
        return $this->products()
            ->orderByDesc('amount')
            ->get()
            ->groupBy('sector')
            ->map(fn (Collection $items) => $items->first());
    }
}