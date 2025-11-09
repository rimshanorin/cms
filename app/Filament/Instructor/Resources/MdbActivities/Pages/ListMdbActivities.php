<?php

namespace App\Filament\Instructor\Resources\MdbActivities\Pages;

use App\Filament\Instructor\Resources\MdbActivities\MdbActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMdbActivities extends ListRecords
{
    protected static string $resource = MdbActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
