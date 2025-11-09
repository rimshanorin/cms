<?php

namespace App\Filament\Instructor\Resources\GdbActivities\Pages;

use App\Filament\Instructor\Resources\GdbActivities\GdbActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGdbActivity extends EditRecord
{
    protected static string $resource = GdbActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
