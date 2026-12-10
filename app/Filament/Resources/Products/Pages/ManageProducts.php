<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\District;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Products\Widgets\ProductStatsOverview;

class ManageProducts extends ManageRecords
{
    protected static string $resource = ProductResource::class;


    protected function getHeaderWidgets(): array
    {
        return [
            ProductStatsOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createDistrict')
                ->label('Tambah Kecamatan')
                ->icon(Heroicon::OutlinedMapPin)
                ->color('gray')
                ->modalWidth('xl')
                ->schema(ProductResource::districtFormSchema())
                ->action(function (array $data): void {
                    District::create($data);
                    Notification::make()->title('Kecamatan ditambahkan')->success()->send();
                }),

            Action::make('editDistrict')
                ->label('Ubah Kecamatan')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->color('gray')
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
                    Notification::make()->title('Kecamatan diperbarui')->success()->send();
                }),

            CreateAction::make()
                ->label('Tambah Komoditas')
                ->modalWidth('lg')
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['district_id']) && filled($this->activeTab)) {
                        $data['district_id'] = District::where('slug', $this->activeTab)->value('id');
                    }

                    return $data;
                }),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [];

        foreach (District::withCount('products')->orderBy('name')->get() as $district) {
            $tabs[$district->slug] = Tab::make($district->name)
                ->badge($district->products_count)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('district_id', $district->id));
        }

        return $tabs;
    }
}