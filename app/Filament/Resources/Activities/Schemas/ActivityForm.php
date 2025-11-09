<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Enums\ActivityStatusesEnum;
use App\Enums\ActivityTypesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('type')
                    ->options(ActivityTypesEnum::class)
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(ActivityStatusesEnum::class)
                    ->default('pending')
                    ->required(),
                DatePicker::make('activity_date')
                    ->required(),
                TextInput::make('session_week')
                    ->numeric()
                    ->default(null),
                TextInput::make('marks_awarded')
                    ->numeric()
                    ->default(null),
                TextInput::make('ticket_id')
                    ->default(null),
                TextInput::make('email_subject')
                    ->email()
                    ->default(null),
            ]);
    }
}
