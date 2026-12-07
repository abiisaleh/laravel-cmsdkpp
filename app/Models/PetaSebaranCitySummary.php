<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetaSebaranCitySummary extends Model
{
    protected $fillable = [
        'peta_sebaran_id',
        'label',
        'value',
        'sort_order',
    ];

    public function petaSebaran(): BelongsTo
    {
        return $this->belongsTo(PetaSebaran::class);
    }
}
