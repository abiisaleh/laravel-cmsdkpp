<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class PetaSebaran extends Model
{
    protected $fillable = [
        'title',
    ];

    public function districts(): HasMany
    {
        return $this->hasMany(PetaSebaranDistrict::class)->orderBy('sort_order');
    }

    public function citySummaries(): HasMany
    {
        return $this->hasMany(PetaSebaranCitySummary::class)->orderBy('sort_order');
    }

    public function productions(): HasManyThrough
    {
        return $this->hasManyThrough(PetaSebaranProduction::class, PetaSebaranDistrict::class);
    }

    public function highlights(): HasManyThrough
    {
        return $this->hasManyThrough(PetaSebaranHighlight::class, PetaSebaranDistrict::class);
    }
}
