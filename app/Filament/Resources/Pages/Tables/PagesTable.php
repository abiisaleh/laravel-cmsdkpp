<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use App\Models\PageCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn (Page $record): string => $record->published_at?->isPast() ? 'Publish' : 'Draf')
                    ->colors([
                        'success' => 'Publish',
                        'warning' => 'Draf',
                    ]),
            ])
            ->filters([
                SelectFilter::make('page_category_id')
                    ->label('Kategori')
                    ->options(
                        PageCategory::query()
                            ->pluck('name', 'id')
                            ->all()
                    )
                    ->searchable(),
                SelectFilter::make('status')
                    ->label('Status publikasi')
                    ->options([
                        'published' => 'Publish',
                        'draft' => 'Draf',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'published' => $query->whereNotNull('published_at'),
                            'draft' => $query->whereNull('published_at'),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus pilihan'),
                ])->label('Aksi massal'),
            ]);
    }
}
