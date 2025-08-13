<?php

// File: app/Filament/Resources/SidiMemberResource/Pages/EditSidiMember.php

namespace App\Filament\Resources\SidiMemberResource\Pages;

use App\Filament\Resources\SidiMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSidiMember extends EditRecord
{
    protected static string $resource = SidiMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('Lihat')
                ->icon('heroicon-o-eye'),
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->icon('heroicon-o-trash'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Data anggota sidi berhasil diperbarui';
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Auto-update sidi_year from sidi_date if sidi_date is changed
        if (isset($data['sidi_date'])) {
            $data['sidi_year'] = date('Y', strtotime($data['sidi_date']));
        }

        return $data;
    }
}
