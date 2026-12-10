<?php

namespace App\Filament\Resources\Products\Widgets;

use App\Models\District;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStatsOverview extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 3; // Menampilkan 6 stat dalam 2 baris x 3 kolom agar proporsional
    }

    protected function getStats(): array
    {
        $totalLandArea = (float) District::sum('agricultural_land_area');

        $totalTanamanPangan = $this->sumSectorInTons('tanaman-pangan');
        $totalHortikultura = $this->sumSectorInTons('hortikultura');
        $totalPerkebunan = $this->sumSectorInTons('perkebunan');
        $totalPeternakan = $this->sumSectorInTons('peternakan');
        $totalSemuaProduksi = $totalTanamanPangan + $totalHortikultura + $totalPerkebunan + $totalPeternakan;

        return [
            Stat::make('Luas lahan pertanian', $this->formatNumber($totalLandArea) . ' Ha')
                ->description('Total ' . District::count() . ' distrik')
                ->descriptionIcon(Heroicon::OutlinedMap)
                ->color('success'),

            Stat::make('Produksi tanaman pangan', $this->formatNumber($totalTanamanPangan) . ' Ton')
                ->description('Padi & jagung seluruh distrik')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color('success'),

            Stat::make('Produksi hortikultura', $this->formatNumber($totalHortikultura) . ' Ton')
                ->description('Sayuran, buah, hias & biofarmaka')
                ->descriptionIcon(Heroicon::OutlinedSquares2x2)
                ->color('warning'),

            Stat::make('Produksi perkebunan', $this->formatNumber($totalPerkebunan) . ' Ton')
                ->description('Kelapa, kakao, pinang, sagu & pala')
                ->descriptionIcon(Heroicon::OutlinedSun)
                ->color('primary'),

            Stat::make('Produksi peternakan', $this->formatNumber($totalPeternakan) . ' Ton')
                ->description('Produksi daging & telur')
                ->descriptionIcon(Heroicon::OutlinedScale)
                ->color('info'),

            Stat::make('Total produksi komoditas', $this->formatNumber($totalSemuaProduksi) . ' Ton')
                ->description(Product::distinct('name')->count('name') . ' jenis komoditas aktif')
                ->descriptionIcon(Heroicon::OutlinedChartBar)
                ->color('gray'),
        ];
    }

    private function sumSectorInTons(string $sector): float
    {
        return (float) Product::query()
            ->where('sector', $sector)
            ->sum('amount');
    }

    private function formatNumber(float $value): string
    {
        $formatted = number_format($value, 2, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}