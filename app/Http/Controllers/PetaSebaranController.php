<?php

namespace App\Http\Controllers;

use App\Models\PetaSebaran;
use App\Models\PetaSebaranCitySummary;
use App\Models\PetaSebaranDistrict;
use App\Models\PetaSebaranHighlight;
use App\Models\PetaSebaranProduction;
use Illuminate\Contracts\View\View;

class PetaSebaranController extends Controller
{
    public function __invoke(): View
    {
        $petaSebaran = PetaSebaran::query()
            ->with(['districts.productions', 'districts.highlights', 'citySummaries'])
            ->findOrFail(1);

        $districts = $petaSebaran->districts
            ->map(fn (PetaSebaranDistrict $district): array => [
                'slug' => $district->slug,
                'name' => $district->name,
                'coordinates' => [
                    (float) $district->coordinates['lat'],
                    (float) $district->coordinates['lng'],
                ],
                'color' => $district->color,
                'status' => $district->status,
                'production' => $district->productions
                    ->map(fn (PetaSebaranProduction $production): array => [
                        'sector' => $production->sector,
                        'group' => $production->production_group,
                        'item' => $production->item,
                        'value' => $production->value,
                    ])
                    ->all(),
                'highlights' => $district->highlights
                    ->map(fn (PetaSebaranHighlight $highlight): array => [
                        'sector' => $highlight->sector,
                        'label' => $highlight->label,
                        'value' => $highlight->value,
                    ])
                    ->all(),
            ])
            ->all();

        $citySummary = $petaSebaran->citySummaries
            ->map(fn (PetaSebaranCitySummary $summary): array => [
                'label' => $summary->label,
                'value' => $summary->value,
            ])
            ->all();

        return view('pages.data-sektoral.peta-sebaran', [
            'districts' => $districts,
            'citySummary' => $citySummary,
        ]);
    }
}
