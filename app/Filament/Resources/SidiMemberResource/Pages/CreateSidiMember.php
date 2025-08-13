<?php

// File: app/Filament/Resources/SidiMemberResource/Pages/CreateSidiMember.php

namespace App\Filament\Resources\SidiMemberResource\Pages;

use App\Filament\Resources\SidiMemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSidiMember extends CreateRecord
{
    protected static string $resource = SidiMemberResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Anggota sidi berhasil ditambahkan';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Auto-set sidi_year from sidi_date if not already set
        if (isset($data['sidi_date']) && !isset($data['sidi_year'])) {
            $data['sidi_year'] = date('Y', strtotime($data['sidi_date']));
        }

        return $data;
    }
}
