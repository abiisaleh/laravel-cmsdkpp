<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Imports\ProductImporter;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Widgets\ProductStatsOverview;
use App\Models\District;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Actions\SelectAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class ManageProducts extends ManageRecords
{
    protected static string $resource = ProductResource::class;

    #[Url]
    public ?string $tahun = null;

    public function mount(): void
    {
        parent::mount();

        if (
            $this->tahun === null ||
            (($this->tahun !== 'all') && ! array_key_exists($this->tahun, $this->getYearOptions()))
        ) {
            $this->tahun = (string) now()->year;
        }
    }

    public function updatedTahun(?string $tahun): void
    {
        if ($tahun !== 'all' && ! array_key_exists((string) $tahun, $this->getYearOptions())) {
            $this->tahun = (string) now()->year;
        }

        $this->dispatch('tahunUpdated', tahun: $this->tahun);
        $this->resetPage();
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ProductStatsOverview::make([
                'tahun' => $this->tahun,
            ]),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            SelectAction::make('tahun')
                ->label('Pilih tahun')
                ->icon(Heroicon::OutlinedCalendar)
                ->options($this->getYearOptions()),

            ActionGroup::make([
                Action::make('createDistrict')
                    ->label('Tambah Distrik')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->modalWidth('xl')
                    ->schema(ProductResource::districtFormSchema())
                    ->action(function (array $data): void {
                        District::create($data);
                        Notification::make()->title('Distrik ditambahkan')->success()->send();
                    }),

                Action::make('editDistrict')
                    ->label('Ubah Distrik')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->modalWidth('xl')
                    ->visible(fn (): bool => filled($this->activeTab))
                    ->fillForm(function (): array {
                        $district = District::where('slug', $this->activeTab)->first();

                        return $district ? [
                            ...$district->toArray(),
                            'location' => ['lat' => (float) $district->latitude, 'lng' => (float) $district->longitude],
                        ] : [];
                    })
                    ->schema(ProductResource::districtFormSchema())
                    ->action(function (array $data): void {
                        District::where('slug', $this->activeTab)->first()?->update($data);
                        Notification::make()->title('Distrik diperbarui')->success()->send();
                    })
                    ->extraModalFooterActions([
                        Action::make('deleteDistrict')
                            ->label('Hapus Distrik')
                            ->icon(Heroicon::OutlinedTrash)
                            ->color('danger')
                            ->extraAttributes(['class' => 'ms-auto']) // Mendorong tombol ke paling kanan
                            ->requiresConfirmation()
                            ->modalHeading('Hapus Distrik')
                            ->modalDescription('Apakah kamu yakin ingin menghapus distrik ini?')
                            ->modalSubmitActionLabel('Ya, Hapus')
                            ->action(function (): void {
                                $district = District::where('slug', $this->activeTab)->first();

                                if (! $district) {
                                    return;
                                }

                                $district->delete();
                                $this->activeTab = District::query()->value('slug');

                                Notification::make()
                                    ->title('Distrik berhasil dihapus')
                                    ->success()
                                    ->send();
                            }),
                    ]),
            ])
                ->label('Distrik')
                ->icon(Heroicon::OutlinedMap)
                ->color('gray')
                ->button(),

            CreateAction::make()
                ->label('Tambah Komoditas')
                ->modalWidth('lg')
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['district_id']) && filled($this->activeTab)) {
                        $data['district_id'] = District::where('slug', $this->activeTab)->value('id');
                    }

                    if (empty($data['year'])) {
                        $data['year'] = in_array($this->tahun, [null, 'all'], true)
                            ? (string) now()->year
                            : (string) $this->tahun;
                    }

                    return $data;
                }),

            ImportAction::make()
                ->importer(ProductImporter::class)
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success'),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [];

        foreach (District::query()
            ->withCount(['products' => function (Builder $query): void {
                if ($this->tahun !== 'all') {
                    $query->where('year', (string) $this->tahun);
                }
            }])
            ->orderBy('name')
            ->get() as $district) {
            $tabs[$district->slug] = Tab::make($district->name)
                ->badge($district->products_count)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('district_id', $district->id));
        }

        return $tabs;
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->modifyQueryUsing(function (Builder $query): Builder {
                if ($this->tahun !== 'all') {
                    $query->where('year', (string) $this->tahun);
                }

                return $query;
            });
    }

    /**
     * @return array<string, string>
     */
    private function getYearOptions(): array
    {
        return collect(range(now()->year, now()->year - 4))
            ->mapWithKeys(fn (int $year): array => [(string) $year => (string) $year])
            ->all();
    }
}