<?php

namespace App\Filament\Instructor\Resources\EmailActivities\Pages;

use App\Filament\Instructor\Resources\EmailActivities\EmailActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEmailActivity extends CreateRecord
{
    protected static string $resource = EmailActivityResource::class;
}
