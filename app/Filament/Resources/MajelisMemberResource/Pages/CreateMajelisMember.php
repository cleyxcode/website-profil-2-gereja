<?php

namespace App\Filament\Resources\MajelisMemberResource\Pages;

use App\Filament\Resources\MajelisMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMajelisMember extends CreateRecord
{
    protected static string $resource = MajelisMemberResource::class;
      protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
