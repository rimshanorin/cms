<?php

namespace App\Filament\Instructor\Resources\EmailActivities\Pages;

use App\Filament\Instructor\Resources\EmailActivities\EmailActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmailActivities extends ListRecords
{
    protected static string $resource = EmailActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
