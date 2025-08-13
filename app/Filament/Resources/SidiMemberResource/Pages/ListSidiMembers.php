<?php

// File: app/Filament/Resources/SidiMemberResource/Pages/ListSidiMembers.php

namespace App\Filament\Resources\SidiMemberResource\Pages;

use App\Filament\Resources\SidiMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSidiMembers extends ListRecords
{
    protected static string $resource = SidiMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Anggota Sidi')
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Anda bisa menambahkan widget statistik di sini jika diperlukan
        ];
    }
}
