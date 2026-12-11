<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PetaSebaranController extends Controller
{
    /**
     * Label sektor sesuai pilihan di admin (ProductResource).
     *
     * @var array<string, string>
     */
    private const SECTOR_LABELS = [
        'tanaman-pangan' => 'Tanaman pangan',
        'hortikultura' => 'Hortikultura',
        'perkebunan' => 'Perkebunan',
        'peternakan' => 'Peternakan',
    ];

    /** Satuan jumlah produksi; admin menginput semua komoditas dalam ton. */
    private const UNIT = 'Ton';

    /**
     * Peta sebaran dari data admin (tabel `districts` dan `products`), dipetakan ke bentuk
     * yang dibaca resources/js/production-map.js.
     *
     * Tahun data = tahun terakhir admin menyimpan/mengubah komoditas (`products.updated_at`).
     * Tanpa `?tahun=`, tampil data terkini (semua komoditas apa adanya di admin);
     * dengan `?tahun=YYYY`, hanya komoditas yang diperbarui pada tahun itu yang dihitung.
     */
    public function __invoke(Request $request): View
    {
        $availableYears = Product::query()
            ->whereNotNull('updated_at')
            ->pluck('updated_at')
            ->map(fn ($date): string => $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $requestedYear = is_string($request->query('tahun')) ? $request->query('tahun') : '';
        $selectedYear = $availableYears->contains($requestedYear) ? $requestedYear : '';

        $districts = District::query()
            ->with(['products' => fn ($query) => $query
                ->when($selectedYear !== '', fn ($query) => $query->whereYear('updated_at', (int) $selectedYear))
                ->orderBy('sector')
                ->orderByDesc('amount')])
            ->orderBy('id')
            ->get();

        $lastUpdated = $districts->flatMap->products->max('updated_at');

        return view('pages.data-sektoral.peta-sebaran', [
            'districts' => $districts->map(fn (District $district): array => $this->districtData($district))->all(),
            'citySummary' => $this->citySummary($districts),
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'lastUpdated' => $lastUpdated?->locale('id'),
        ]);
    }

    /**
     * @return array{slug: string, name: string, coordinates: array{0: float, 1: float}, color: string, status: string, production: list<array{sector: string, group: string, item: string, value: string}>, highlights: list<array{sector: string, label: string, value: string}>}
     */
    private function districtData(District $district): array
    {
        // Per sektor di distrik ini: total produksi (hasil kalkulasi) dan komoditas terbesarnya.
        $highlights = $district->products
            ->groupBy('sector')
            ->sortBy(fn (Collection $products, string $sector): int|false => array_search($sector, array_keys(self::SECTOR_LABELS), true))
            ->map(function (Collection $products, string $sector): array {
                $largest = $products->sortByDesc('amount')->first();

                return [
                    'sector' => $this->filterKey($sector),
                    'label' => 'Total '.mb_strtolower($this->sectorLabel($sector)).' · '.$products->count().' komoditas',
                    'value' => $this->formatAmount($products->sum('amount')).' (terbesar: '.$largest->name.')',
                ];
            })
            ->values()
            ->prepend([
                'sector' => 'semua',
                'label' => 'Luas lahan pertanian',
                'value' => $this->formatNumber($district->agricultural_land_area).' Ha',
            ])
            ->all();

        $lastUpdated = $district->products->max('updated_at')?->locale('id');
        $status = trim((string) $district->description);
        $status = $lastUpdated
            ? trim($status.' Data diperbarui '.$lastUpdated->translatedFormat('j F Y').'.')
            : trim($status.' Belum ada data komoditas untuk periode ini.');

        return [
            'slug' => $district->slug,
            'name' => $district->name,
            'coordinates' => [(float) $district->latitude, (float) $district->longitude],
            'color' => $district->color,
            'status' => $status,
            'production' => $district->products
                ->map(fn (Product $product): array => [
                    'sector' => $this->filterKey($product->sector),
                    'group' => $this->sectorLabel($product->sector),
                    'item' => $product->name,
                    'value' => $this->formatAmount($product->amount),
                ])
                ->values()
                ->all(),
            'highlights' => $highlights,
        ];
    }

    /**
     * Ringkasan tingkat kota: total luas lahan dan total produksi per sektor.
     *
     * @param  Collection<int, District>  $districts
     * @return list<array{label: string, value: string}>
     */
    private function citySummary(Collection $districts): array
    {
        if ($districts->isEmpty()) {
            return [];
        }

        $products = $districts->flatMap->products;

        return collect(self::SECTOR_LABELS)
            ->map(fn (string $label, string $sector): ?array => ($total = $products->where('sector', $sector)->sum('amount')) > 0
                ? ['label' => 'Produksi '.mb_strtolower($label), 'value' => $this->formatAmount($total)]
                : null)
            ->filter()
            ->prepend([
                'label' => 'Luas lahan pertanian',
                'value' => $this->formatNumber($districts->sum('agricultural_land_area')).' Ha',
            ])
            ->values()
            ->all();
    }

    /** Peternakan dan perkebunan berbagi satu tombol filter di peta. */
    private function filterKey(string $sector): string
    {
        return in_array($sector, ['peternakan', 'perkebunan'], true) ? 'peternakan-perkebunan' : $sector;
    }

    private function sectorLabel(string $sector): string
    {
        return self::SECTOR_LABELS[$sector] ?? $sector;
    }

    private function formatAmount(float|string|null $amount): string
    {
        return $this->formatNumber($amount).' '.self::UNIT;
    }

    /** Format Indonesia tanpa nol desimal berlebih: 1450.00 → "1.450", 372.60 → "372,6". */
    private function formatNumber(float|string|null $number): string
    {
        $formatted = number_format((float) $number, 2, ',', '.');

        return str_contains($formatted, ',') ? rtrim(rtrim($formatted, '0'), ',') : $formatted;
    }
}
