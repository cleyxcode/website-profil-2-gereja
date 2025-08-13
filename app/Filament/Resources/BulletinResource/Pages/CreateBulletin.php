<?php

namespace App\Filament\Resources\BulletinResource\Pages;

use App\Filament\Resources\BulletinResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBulletin extends CreateRecord
{
    protected static string $resource = BulletinResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Jika file_path ada, ambil informasi file
        if (isset($data['file_path'])) {
            $filePath = $data['file_path'];

            // Jika original_filename tidak diset, ambil dari file path
            if (empty($data['original_filename'])) {
                $data['original_filename'] = basename($filePath);
            }

            // Jika file_size tidak diset, ambil dari storage
            if (empty($data['file_size'])) {
                $fullPath = storage_path('app/public/' . $filePath);
                if (file_exists($fullPath)) {
                    $data['file_size'] = filesize($fullPath);
                }
            }
        }

        // Set published_at jika status adalah published
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
