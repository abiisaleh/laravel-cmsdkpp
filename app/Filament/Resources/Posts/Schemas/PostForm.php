<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use App\Models\PostCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use LogicException;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->live(onBlur: true)
                            ->maxLength(255)
                            ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->maxLength(255)
                            ->unique(Post::class, 'slug', ignoreRecord: true),

                        RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->columnSpan('full'),

                        Select::make('post_category_id')
                            ->label('Kategori')
                            ->relationship('postCategory', 'name')
                            ->searchable()
                            ->preload()
                            ->manageOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Kategori Baru')
                                    ->live(onBlur: true)
                                    ->required()
                                    ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug($state)))
                                    ->maxLength(255),
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->dehydrated()
                                    ->disabled()
                                    ->unique(PostCategory::class, 'slug', ignoreRecord: true)
                                    ->required(),
                            ])
                            ->manageOptionActions(fn (Action $action) => $action->extraModalFooterActions([
                                Action::make('delete')
                                    ->label('Hapus kategori')
                                    ->color('danger')
                                    ->requiresConfirmation()
                                    ->action(function (Select $component): void {
                                        $category = $component->getSelectedRecord()
                                            ?? throw new LogicException('Kategori yang dipilih tidak ditemukan.');

                                        $category->delete();
                                        $component->state(null);
                                        $component->refreshSelectedOptionLabel();
                                    }),
                            ]))
                            ->required(),

                        DatePicker::make('published_at')
                            ->label('Tanggal publikasi')
                            ->default(today())
                            ->helperText('Berita tampil di portal mulai tanggal ini. Kosongkan untuk menyimpan sebagai draf.'),
                    ])
                    ->columns(2),

                Section::make('Gambar')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('post-images')
                            ->hiddenLabel()
                            ->acceptedFileTypes(['image/jpeg']),
                    ])
                    ->collapsible(),
            ]);
    }
}
