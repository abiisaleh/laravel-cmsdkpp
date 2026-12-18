<?php

namespace App\Filament\Imports;

use App\Models\District;
use App\Models\Product;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Str;

class ProductImporter extends Importer
{
    protected static ?string $model = Product::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('district')
                ->label('Distrik')
                ->examples([
                    'Abepura',
                    'Heram',
                    'Jayapura Selatan',
                    'Muara Tami',
                ])
                ->relationship(resolveUsing: function (string $state): ?District {
                    return District::query()
                        ->where('name', 'like', trim($state))
                        ->orWhere('slug', Str::slug($state))
                        ->first();
                })
                ->requiredMapping()
                ->rules(['required']),

            ImportColumn::make('sector')
                ->label('Sektor')
                ->examples([
                    'Hortikultura',
                    'Tanaman Pangan',
                    'Perkebunan',
                    'Peternakan',
                ])
                ->castStateUsing(fn (string $state): string => Str::slug(trim($state)))
                ->requiredMapping()
                ->rules(['required', 'in:tanaman-pangan,hortikultura,perkebunan,peternakan']),

            ImportColumn::make('name')
                ->label('Komoditas')
                ->examples([
                    'Kangkung',
                    'Padi',
                    'Kelapa',
                    'Telur Ayam',
                ])
                ->requiredMapping()
                ->rules(['required', 'max:255']),

            ImportColumn::make('amount')
                ->label('Produksi')
                ->examples([
                    800,
                    1250.5,
                    450,
                    320.75,
                ])
                ->numeric()
                ->requiredMapping()
                ->rules(['required', 'numeric', 'min:0']),

            ImportColumn::make('year')
                ->label('Tahun')
                ->examples([
                    2026,
                    2026,
                    2026,
                    2026,
                ])
                ->numeric()
                ->requiredMapping()
                ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): ?Product
    {
        // Otomatis perbarui jika kombinasi distrik, sektor, komoditas, dan tahun sudah ada
        return Product::firstOrNew([
            'district_id' => $this->record->district_id ?? $this->data['district'] ?? null,
            'sector' => Str::slug(trim($this->data['sector'] ?? '')),
            'name' => trim($this->data['name'] ?? ''),
            'year' => (int) ($this->data['year'] ?? date('Y')),
        ]);
    }

    protected function beforeSave(): void
    {
        $this->record->unit = 'Ton';
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import komoditas selesai. ' . number_format($import->successful_rows) . ' baris berhasil diimpor.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diimpor.';
        }

        return $body;
    }
}