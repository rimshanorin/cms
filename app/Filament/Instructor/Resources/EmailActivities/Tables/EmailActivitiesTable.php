<?php

namespace App\Filament\Instructor\Resources\EmailActivities\Tables;

use App\Enums\StatusesEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EmailActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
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
              TextColumn::make('activity_date')
                ->label('Date')
                ->date()
                ->sortable(),
            ])
            ->filters([
                //
                 SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'replied' => 'Replied',
                ]),
            ])
            ->recordActions([
                  ViewAction::make(),
               EditAction::make(),
               DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
