<?php

namespace App\Filament\Resources\CongregationProfileResource\Pages;

use App\Filament\Resources\CongregationProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCongregationProfiles extends ListRecords
{
    protected static string $resource = CongregationProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
