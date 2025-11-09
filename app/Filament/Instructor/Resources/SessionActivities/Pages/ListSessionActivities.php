<?php

namespace App\Filament\Instructor\Resources\SessionActivities\Pages;

use App\Filament\Instructor\Resources\SessionActivities\SessionActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSessionActivities extends ListRecords
{
    protected static string $resource = SessionActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
