<?php

namespace App\Filament\Instructor\Resources\EmailActivities\Schemas;

use App\Enums\StatusesEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class EmailActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
     TextColumn::make('user.name')
                   ->label('Instructor')
                    ->searchable()
                    ->sortable(),
               TextColumn::make('email_subject')
                  ->label('Subject')
                    ->searchable()
                    ->sortable(),
               TextColumn::make('status')
                ->label('Status')
                    ->badge()
                    ->color(fn (StatusesEnum $state): string => match ($state) {
                        StatusesEnum::PENDING => 'warning',
                        StatusesEnum::IN_PROGRESS => 'info',
                        StatusesEnum::COMPLETED => 'success',
                        StatusesEnum::OVERDUE => 'danger',
                        StatusesEnum::REPLIED => 'primary',
                        StatusesEnum::RESOLVED => 'success',
                        StatusesEnum::CLOSED => 'gray',
                        default => 'secondary',
                    })
                    ->searchable(),
            ]);
    }
}
