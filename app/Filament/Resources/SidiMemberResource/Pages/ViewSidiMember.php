<?php

// File: app/Filament/Resources/SidiMemberResource/Pages/ViewSidiMember.php

namespace App\Filament\Resources\SidiMemberResource\Pages;

use App\Filament\Resources\SidiMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSidiMember extends ViewRecord
{
    protected static string $resource = SidiMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit')
                ->icon('heroicon-o-pencil-square'),
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->icon('heroicon-o-trash'),
        ];
    }
}
