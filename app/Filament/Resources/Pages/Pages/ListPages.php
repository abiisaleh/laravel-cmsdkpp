<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\PageCategory;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

class ListPages extends ListRecords
{
    protected static string $resource = PageResource::class;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Kelola konten halaman statis (seperti Profil, Visi Misi, dan Struktur Organisasi) pada website.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $categories = PageCategory::query()
            // ->withCount('pages') // Opsional: jika relasi 'pages' ada di model PageCategory
            ->get();

        foreach ($categories as $category) {
            $tabs["category-{$category->id}"] = Tab::make($category->name)
                ->badge($category->pages_count) // Opsional: tampilkan jumlah halaman per kategori
                ->modifyQueryUsing(fn (Builder $query) => $query->where('page_category_id', $category->id));
        }

        return $tabs;
    }
}
