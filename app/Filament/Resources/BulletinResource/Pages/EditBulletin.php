<?php

namespace App\Filament\Resources\BulletinResource\Pages;

use App\Filament\Resources\BulletinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditBulletin extends EditRecord
{
    protected static string $resource = BulletinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('Lihat'),
            Actions\DeleteAction::make()
                ->label('Hapus'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Pastikan file_path ditampilkan dengan benar di form
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $originalRecord = $this->getRecord();

        // Handle file replacement
        if (isset($data['file_path']) && $data['file_path'] !== $originalRecord->file_path) {
            // Hapus file lama jika ada file baru
            if ($originalRecord->file_path && Storage::exists($originalRecord->file_path)) {
                Storage::delete($originalRecord->file_path);
            }

            // Update informasi file baru
            $filePath = $data['file_path'];

            if (empty($data['original_filename'])) {
                $data['original_filename'] = basename($filePath);
            }

            if (empty($data['file_size'])) {
                $fullPath = storage_path('app/public/' . $filePath);
                if (file_exists($fullPath)) {
                    $data['file_size'] = filesize($fullPath);
                }
            }
        }

        // Set published_at jika status berubah menjadi published
        if ($data['status'] === 'published' &&
            $originalRecord->status !== 'published' &&
            empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
