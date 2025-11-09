<?php

namespace App\Filament\Resources\Reports\Schemas;

use App\Enums\PeriodStatusesEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                Select::make('period')
                    ->options(PeriodStatusesEnum::class)
                    ->default('weekly')
                    ->required(),
                TextInput::make('total_activities')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('completed')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('pending')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('performance_score')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('generated_at')
                    ->required(),
            ]);
    }
}
