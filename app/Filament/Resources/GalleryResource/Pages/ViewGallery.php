<?php

namespace App\Filament\Resources\GalleryResource\Pages;

use App\Filament\Resources\GalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class ViewGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;
 protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
