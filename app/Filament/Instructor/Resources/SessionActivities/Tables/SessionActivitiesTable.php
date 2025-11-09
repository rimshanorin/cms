<?php

namespace App\Filament\Instructor\Resources\SessionActivities\Tables;

use App\Models\SessionActivity;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SessionActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
          TextColumn::make('user.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),

              TextColumn::make('session_week')
                    ->label('Week')
                    ->sortable()
                    ->searchable(),

              TextColumn::make('attendance_count')
                    ->label('Attendance')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 8 => 'success',
                        $state >= 5 => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),

             TextColumn::make('participation_points')
                    ->label('Participation')
                    ->sortable(),

               TextColumn::make('activity_date')
                    ->label('Activity Date')
                    ->date()
                    ->sortable(),
              TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
              TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
                     Filter::make('Low Attendance')
                    ->query(fn (Builder $query): Builder => $query->where('attendance_count', '<', 5))
                    ->label('Low Attendance (<5)'),

           SelectFilter::make('session_week')
                    ->label('Filter by Week')
                    ->options(
                        SessionActivity::query()
                            ->pluck('session_week', 'session_week')
                            ->toArray()
                    ),
            ])
            ->recordActions([
                      ViewAction::make(),
               EditAction::make(),
               DeleteAction::make(),


                   // 🟢 Quick Action: Mark as Reviewed
              Action::make('markReviewed')
                    ->label('Mark as Reviewed')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status !== 'reviewed')
                    ->action(function ($record) {
                        $record->update(['status' => 'reviewed']);
                    }),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),


                // ]),

                   BulkActionGroup::make([
                  DeleteBulkAction::make(),

                    BulkAction::make('markAllReviewed')
                        ->label('Mark Selected as Reviewed')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update(['status' => 'reviewed']);
                            }
                        }),
                ]),
            ])
            ->emptyStateActions([
              CreateAction::make(),


            ]);
    }
}
