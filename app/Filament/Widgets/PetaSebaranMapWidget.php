<?php

namespace App\Filament\Widgets;

use App\Models\PetaSebaran;
use Filament\Widgets\Widget;

class PetaSebaranMapWidget extends Widget
{
    protected string $view = 'filament.widgets.peta-sebaran-map-widget';

    // Agar peta membentang penuh (full width) di atas tabel
    protected int|string|array $columnSpan = 'full';

    public function getDistricts(): array
    {
        $petaSebaran = PetaSebaran::with(['districts' => fn ($q) => $q->withCount(['productions', 'highlights'])])
            ->find(1);

        if (! $petaSebaran) {
            return [];
        }

        return $petaSebaran->districts->map(function ($district) {
            $coordinates = $district->coordinates ?? [];

            if (isset($coordinates['lat'], $coordinates['lng'])) {
                $coordinates = [$coordinates['lat'], $coordinates['lng']];
            }

            return [
                'id' => $district->id,
                'name' => $district->name,
                'coordinates' => array_map(
                    static fn ($coordinate): float => (float) $coordinate,
                    array_values($coordinates),
                ),
                'color' => $district->color,
                'productions' => $district->productions_count,
                'highlights' => $district->highlights_count,
            ];
        })->toArray();
    }
}
