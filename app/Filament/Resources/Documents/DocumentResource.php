<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\ManageDocuments;
use App\Models\Document;
use App\Models\DocumentCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use LogicException;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Dokumen';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryFileUpload::make('file')
                    ->collection('document-files')
                    ->downloadable()
                    ->columnSpanFull()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state instanceof TemporaryUploadedFile) {
                            // Mengambil nama file tanpa ekstensi (misal: "laporan-2026.pdf" -> "laporan-2026")
                            $filename = pathinfo($state->getClientOriginalName(), PATHINFO_FILENAME);

                            $set('title', $filename);
                        }
                    }),
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Deskripsi singkat')
                    ->helperText('Opsional. Ikut dicari saat pengunjung menelusuri dokumen di portal.')
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),
                Select::make('document_category_id')
                    ->label('Kategori')
                    ->relationship('documentCategory', 'name')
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
                            ->unique(DocumentCategory::class, 'slug', ignoreRecord: true)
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
                Select::make('year')
                    ->label('Tahun')
                    ->options(function () {
                        $years = range(now()->year + 1, now()->year - 100);
                        $stringYears = array_map('strval', $years); // Ubah integer ke string

                        return array_combine($stringYears, $stringYears);
                    })
                    ->default(now()->year)
                    ->searchable()
                    ->required(),
                DatePicker::make('published_at')
                    ->label('Tanggal publikasi')
                    ->default(now()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->icon(function (Document $record): string {
                        $extension = strtolower(pathinfo(
                            $record->getFirstMedia('document-files')?->file_name ?? '',
                            PATHINFO_EXTENSION,
                        ));

                        return match ($extension) {
                            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'tif', 'tiff' => 'heroicon-m-photo',
                            'xls', 'xlsx', 'xlsm', 'csv', 'ods' => 'heroicon-m-table-cells',
                            'ppt', 'pptx', 'odp' => 'heroicon-m-presentation-chart-bar',
                            'mp3', 'wav', 'aac', 'ogg', 'm4a', 'flac' => 'heroicon-m-musical-note',
                            'mp4', 'mov', 'avi', 'mkv', 'webm' => 'heroicon-m-video-camera',
                            'zip', 'rar', '7z', 'tar', 'gz' => 'heroicon-m-archive-box',
                            default => 'heroicon-m-document-text',
                        };
                    })
                    ->iconColor(function (Document $record): string {
                        $extension = strtolower(pathinfo(
                            $record->getFirstMedia('document-files')?->file_name ?? '',
                            PATHINFO_EXTENSION,
                        ));

                        return match ($extension) {
                            'pdf' => 'danger',
                            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'tif', 'tiff',
                            'mp4', 'mov', 'avi', 'mkv', 'webm' => 'info',
                            'xls', 'xlsx', 'xlsm', 'csv', 'ods' => 'success',
                            'ppt', 'pptx', 'odp' => 'warning',
                            'mp3', 'wav', 'aac', 'ogg', 'm4a', 'flac' => 'primary',
                            default => 'gray',
                        };
                    })
                    ->searchable(),
                TextColumn::make('documentCategory.name')
                    ->label('Kategori')
                    ->searchable(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->searchable(),
                ToggleColumn::make('published_at')
                    ->label('Publikasi')
                    ->getStateUsing(fn (Document $record): bool => (bool) $record->published_at?->isPast())
                    ->updateStateUsing(function (Document $record, bool $state): void {
                        $record->update([
                            'published_at' => $state ? now() : null,
                        ]);

                        Notification::make()
                            ->title($state ? 'Dokumen dipublikasikan' : 'Publikasi dokumen dibatalkan')
                            ->success()
                            ->send();
                    })
                    ->onColor('success')
                    ->offColor('gray'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('download')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Document $record) {
                        $media = $record->getFirstMedia('document-files');

                        if ($media === null) {
                            Notification::make()
                                ->title('Dokumen belum memiliki file')
                                ->danger()
                                ->send();

                            return;
                        }

                        $disk = Storage::disk($media->disk);
                        $path = $media->getPathRelativeToRoot();

                        if (! $disk->exists($path)) {
                            Notification::make()
                                ->title('File tidak ditemukan di storage')
                                ->danger()
                                ->send();

                            return;
                        }

                        return $disk->download($path, $media->file_name);
                    }),
                ActionGroup::make([
                    EditAction::make()->label('Ubah')->color('warning'),
                    DeleteAction::make()->label('Hapus'),
                ])->label('Aksi lainnya'),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()->label('Hapus pilihan'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDocuments::route('/'),
        ];
    }
}
