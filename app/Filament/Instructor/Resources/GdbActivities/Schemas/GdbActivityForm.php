<?php

namespace App\Filament\Instructor\Resources\GdbActivities\Schemas;

use App\Enums\StatusesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GdbActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
           Select::make('user_id')
                  ->label('Instructor')
                  ->relationship('user', 'name')
                  ->searchable()
                  ->required(),
            TextInput::make('gdb_identifier')
            ->label('GDB ID')
            ->required()
            ->maxLength(255),
         TextInput::make('marks_awarded')
            ->label('Marks Awarded')
            ->numeric()
            ->nullable(),
          Textarea::make('notes')
            ->label('Notes')
            ->nullable(),
           Select::make('status')
            ->label('Status')
                    ->options(StatusesEnum::class)
                    ->required(),
           DatePicker::make('activity_date')
           ->label('Activity Date')
            ->required(),
            ]);
    }
}
