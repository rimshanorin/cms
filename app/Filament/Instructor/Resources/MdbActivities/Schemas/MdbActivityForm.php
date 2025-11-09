<?php

namespace App\Filament\Instructor\Resources\MdbActivities\Schemas;

use App\Enums\StatusesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MdbActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->label('Instructor'),
               Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->label('Description'),
                Select::make('status')
                    ->options(StatusesEnum::class)

                 
                    ->required()
                    ->label('Status'),
             DatePicker::make('activity_date')
                 ->required()
                    ->label('Activity Date'),
            ]);
    }
}
