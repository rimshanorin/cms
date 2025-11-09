<?php

namespace App\Filament\Instructor\Resources\GdbActivities\Pages;

use App\Filament\Instructor\Resources\GdbActivities\GdbActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGdbActivities extends ListRecords
{
    protected static string $resource = GdbActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
