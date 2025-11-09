<?php

namespace App\Filament\Instructor\Resources\SessionActivities\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SessionActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              Select::make('user_id')
                ->relationship('user', 'name')
                ->label('Instructor')
                ->required(),
TextInput::make('session_week')
->numeric()
->label('Session Week')
->required(),
TextInput::make('attendance_count')
->numeric()
 ->label('Attendance Count')
->nullable(),
TextInput::make('participation_points')
->numeric()
->label('Participation Points')
->nullable(),
Textarea::make('notes')
  ->label('Notes')
                    ->maxLength(500)
                    ->nullable()
                    ->columnSpanFull(),
DatePicker::make('activity_date')
 ->label('Activity Date')
->required(),
            ]);
    }
}
