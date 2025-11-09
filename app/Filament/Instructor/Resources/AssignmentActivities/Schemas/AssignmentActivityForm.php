<?php

namespace App\Filament\Instructor\Resources\AssignmentActivities\Schemas;

use App\Enums\StatusesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AssignmentActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),

                TextInput::make('assignment_title')
                    ->maxLength(255),

                TextInput::make('marks_awarded')
                    ->numeric(),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Select::make('status')
                 ->label('Status')
                    ->options(StatusesEnum::class)
                    ->required(),
                DatePicker::make('activity_date'),
            ]);
    }
}
