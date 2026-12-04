<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageDocuments extends ManageRecords
{
    protected static string $resource = DocumentResource::class;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Kelola arsip dan publikasi dokumen resmi yang dapat diunduh oleh pengunjung website.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Upload Dokumen'),
        ];
    }
}
