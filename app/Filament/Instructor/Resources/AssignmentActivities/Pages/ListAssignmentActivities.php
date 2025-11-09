<?php

namespace App\Filament\Instructor\Resources\AssignmentActivities\Pages;

use App\Filament\Instructor\Resources\AssignmentActivities\AssignmentActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssignmentActivities extends ListRecords
{
    protected static string $resource = AssignmentActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
