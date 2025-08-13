<?php

namespace App\Filament\Resources\MajelisMemberResource\Pages;

use App\Filament\Resources\MajelisMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMajelisMember extends EditRecord
{
    protected static string $resource = MajelisMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
