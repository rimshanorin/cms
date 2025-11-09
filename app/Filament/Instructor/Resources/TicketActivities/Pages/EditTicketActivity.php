<?php

namespace App\Filament\Instructor\Resources\TicketActivities\Pages;

use App\Filament\Instructor\Resources\TicketActivities\TicketActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTicketActivity extends EditRecord
{
    protected static string $resource = TicketActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
