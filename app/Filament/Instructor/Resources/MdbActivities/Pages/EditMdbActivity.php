<?php

namespace App\Filament\Instructor\Resources\MdbActivities\Pages;

use App\Filament\Instructor\Resources\MdbActivities\MdbActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMdbActivity extends EditRecord
{
    protected static string $resource = MdbActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
