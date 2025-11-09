<?php

namespace App\Filament\Instructor\Resources\SessionActivities\Pages;

use App\Filament\Instructor\Resources\SessionActivities\SessionActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSessionActivity extends EditRecord
{
    protected static string $resource = SessionActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
