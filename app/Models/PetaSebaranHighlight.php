<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetaSebaranHighlight extends Model
{
    protected $fillable = [
        'peta_sebaran_district_id',
        'sector',
        'label',
        'value',
        'sort_order',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(PetaSebaranDistrict::class, 'peta_sebaran_district_id');
    }
}
