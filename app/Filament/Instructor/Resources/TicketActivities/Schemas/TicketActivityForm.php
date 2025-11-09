<?php

namespace App\Filament\Instructor\Resources\TicketActivities\Schemas;

use App\Enums\StatusesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TicketActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Instructor')
                   ,
               TextInput::make('ticket_id')
                 ->label('Ticket ID')
                    ->maxLength(100)
                    ->required(),
               TextInput::make('description')
                  ->label('Description')
                    ->maxLength(1000)
                    ->nullable()
                    ->columnSpanFull(),
              Select::make('status')
               ->options(StatusesEnum::class)
                  ->required(),
        
              DatePicker::make('activity_date')
                 ->label('Activity Date')
                    ->required(),
            ]);
    }
}
