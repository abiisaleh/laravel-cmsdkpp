<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('quick_publish')
                ->label('Terbitkan sekarang')
                ->icon(Heroicon::RocketLaunch)
                ->color('info')
                ->keyBindings(['mod+shift+p'])
                ->visible(fn (Post $record): bool => ! $record->published_at?->isPast())
                ->action(function (Post $record): void {
                    $record->update(['published_at' => now()]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Berita diterbitkan')
                        ->success()
                        ->send();
                }),
            Action::make('unpublish')
                ->label('Jadikan draf')
                ->icon(Heroicon::XCircle)
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Jadikan berita ini draf?')
                ->modalDescription('Berita akan disembunyikan dari beranda dan halaman Warta kegiatan sampai diterbitkan kembali.')
                ->modalSubmitActionLabel('Ya, jadikan draf')
                ->visible(fn (Post $record): bool => (bool) $record->published_at?->isPast())
                ->action(function (Post $record): void {
                    $record->update(['published_at' => null]);
                    $this->refreshFormData(['published_at']);

                    Notification::make()
                        ->title('Berita dijadikan draf')
                        ->warning()
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
