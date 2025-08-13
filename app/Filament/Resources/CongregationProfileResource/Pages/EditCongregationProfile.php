<?php

namespace App\Filament\Resources\CongregationProfileResource\Pages;

use App\Filament\Resources\CongregationProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCongregationProfile extends EditRecord
{
    protected static string $resource = CongregationProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
      protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
