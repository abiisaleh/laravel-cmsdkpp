<?php

namespace App\Filament\Resources\Products\Widgets;

use App\Models\District;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class ProductStatsOverview extends BaseWidget
{
    public ?string $tahun = null;

    protected int|string|array $columnSpan = 'full';

    #[On('tahunUpdated')]
    public function setTahun(?string $tahun): void
    {
        $this->tahun = $tahun;
    }

    protected function getColumns(): int
    {
        return 3; // Menampilkan 6 stat dalam 2 baris x 3 kolom agar proporsional
    }

    protected function getStats(): array
    {
        $productQuery = $this->productQuery();
        $totalLandArea = (float) District::sum('agricultural_land_area');

        $totalTanamanPangan = $this->sumSectorInTons('tanaman-pangan');
        $totalHortikultura = $this->sumSectorInTons('hortikultura');
        $totalPerkebunan = $this->sumSectorInTons('perkebunan');
        $totalPeternakan = $this->sumSectorInTons('peternakan');
        $totalSemuaProduksi = $totalTanamanPangan + $totalHortikultura + $totalPerkebunan + $totalPeternakan;

        return [
            Stat::make('Luas lahan pertanian', $this->formatNumber($totalLandArea).' Ha')
                ->description('Luas lahan terkini · Total '.District::count().' distrik')
                ->descriptionIcon(Heroicon::OutlinedMap)
                ->color('success'),

            Stat::make('Produksi tanaman pangan', $this->formatNumber($totalTanamanPangan).' Ton')
                ->description($this->yearDescription('Padi & jagung seluruh distrik'))
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color('success'),

            Stat::make('Produksi hortikultura', $this->formatNumber($totalHortikultura).' Ton')
                ->description($this->yearDescription('Sayuran, buah, hias & biofarmaka'))
                ->descriptionIcon(Heroicon::OutlinedSquares2x2)
                ->color('warning'),

            Stat::make('Produksi perkebunan', $this->formatNumber($totalPerkebunan).' Ton')
                ->description($this->yearDescription('Kelapa, kakao, pinang, sagu & pala'))
                ->descriptionIcon(Heroicon::OutlinedSun)
                ->color('primary'),

            Stat::make('Produksi peternakan', $this->formatNumber($totalPeternakan).' Ton')
                ->description($this->yearDescription('Produksi daging & telur'))
                ->descriptionIcon(Heroicon::OutlinedScale)
                ->color('info'),

            Stat::make('Total produksi komoditas', $this->formatNumber($totalSemuaProduksi).' Ton')
                ->description($this->yearDescription((string) $productQuery->distinct('name')->count('name').' jenis komoditas aktif'))
                ->descriptionIcon(Heroicon::OutlinedChartBar)
                ->color('gray'),
        ];
    }

    private function sumSectorInTons(string $sector): float
    {
        return (float) $this->productQuery()
            ->where('sector', $sector)
            ->sum('amount');
    }

    private function productQuery(): Builder
    {
        return Product::query()
            ->when(
                filled($this->tahun) && $this->tahun !== 'all',
                fn (Builder $query): Builder => $query->where('year', (string) $this->tahun),
            );
    }

    private function yearDescription(string $description): string
    {
        return filled($this->tahun) && $this->tahun !== 'all' ? "{$description} · {$this->tahun}" : $description;
    }

    private function formatNumber(float $value): string
    {
        $formatted = number_format($value, 2, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}