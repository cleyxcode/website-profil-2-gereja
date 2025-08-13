<?php

namespace App\Filament\Resources\CongregationProfileResource\Pages;

use App\Filament\Resources\CongregationProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCongregationProfile extends CreateRecord
{
    protected static string $resource = CongregationProfileResource::class;
      protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
