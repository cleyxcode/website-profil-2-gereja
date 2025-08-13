<?php

namespace App\Filament\Resources\DevotionResource\Pages;

use App\Filament\Resources\DevotionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDevotion extends CreateRecord
{
    protected static string $resource = DevotionResource::class;
       protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
