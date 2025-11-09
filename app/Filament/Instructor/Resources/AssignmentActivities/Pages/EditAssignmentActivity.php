<?php

namespace App\Filament\Instructor\Resources\AssignmentActivities\Pages;

use App\Filament\Instructor\Resources\AssignmentActivities\AssignmentActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAssignmentActivity extends EditRecord
{
    protected static string $resource = AssignmentActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
