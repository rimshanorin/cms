<?php

namespace App\Filament\Instructor\Resources\EmailActivities\Pages;

use App\Filament\Instructor\Resources\EmailActivities\EmailActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEmailActivity extends EditRecord
{
    protected static string $resource = EmailActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
