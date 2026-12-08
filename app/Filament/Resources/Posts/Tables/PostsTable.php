<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
use App\Models\PostCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->label('Gambar')
                    ->collection('post-images')
                    ->conversion('thumb')
                    ->wrap()
                    ->alt(fn (Post $record): string => "Lihat {$record->title}"),

                TextColumn::make('title')
                    ->label('Judul')
                    ->wrap()
                    ->lineClamp(2)
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium),

                TextColumn::make('postCategory.name')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn (Post $record): string => $record->published_at?->isPast() ? 'Publish' : 'Draf')
                    ->colors([
                        'success' => 'Publish',
                        'warning' => 'Draf',
                    ]),
            ])
            ->filters([
                SelectFilter::make('post_category_id')
                    ->label('Kategori')
                    ->options(
                        PostCategory::query()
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
            ->defaultSort('published_at', 'desc')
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
