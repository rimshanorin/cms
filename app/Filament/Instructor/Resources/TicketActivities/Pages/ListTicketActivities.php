<?php

namespace App\Filament\Instructor\Resources\TicketActivities\Pages;

use App\Filament\Instructor\Resources\TicketActivities\TicketActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTicketActivities extends ListRecords
{
    protected static string $resource = TicketActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
