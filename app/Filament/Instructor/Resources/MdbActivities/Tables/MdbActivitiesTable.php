<?php

namespace App\Filament\Instructor\Resources\MdbActivities\Tables;

use App\Enums\StatusesEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MdbActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
        TextColumn::make('user.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),
             TextColumn::make('status')
                      ->label('Status')
                    ->sortable()
                    ->badge()
                    // ->colors([
                    //     'warning' => 'pending',
                    //     'success' => 'completed',
                    // ])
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
                      ->label('Activity Date')
                    ->date()
                    ->sortable(),
               TextColumn::make('created_at')
                     ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
              TextColumn::make('updated_at')
                       ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
                SelectFilter::make('status')
                    ->label('Filter by Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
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
