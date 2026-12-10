<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'district_id',
        'sector',
        'name',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function getFormattedValueAttribute(): string
    {
        $formatted = number_format((float) $this->amount, 2, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return "{$formatted} {$this->unit}";
    }

    public static function getCitySummary(): Collection
    {
        return static::query()
            ->select('sector', 'unit', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('sector', 'unit')
            ->get()
            ->map(function ($row) {
                $formatted = rtrim(rtrim(number_format((float) $row->total_amount, 2, ',', '.'), '0'), ',');

                return [
                    'sector' => $row->sector,
                    'total' => "{$formatted} {$row->unit}",
                    'raw_total' => (float) $row->total_amount,
                    'unit' => $row->unit,
                ];
            });
    }
}