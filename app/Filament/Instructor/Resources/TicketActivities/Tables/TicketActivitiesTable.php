<?php

namespace App\Filament\Instructor\Resources\TicketActivities\Tables;

use App\Enums\StatusesEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TicketActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
       TextColumn::make('user.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ticket_id')
                    ->label('Ticket ID')
                    ->sortable()
                    ->searchable(),

              TextColumn::make('description')
                    ->label('Description')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->description),

               TextColumn::make('status')
                    ->label('Status')
                    ->badge()

                     ->color(fn (StatusesEnum $state): string => match ($state) {
        StatusesEnum::PENDING => 'warning',
        StatusesEnum::IN_PROGRESS => 'info',
        StatusesEnum::RESOLVED => 'success',
        StatusesEnum::CLOSED => 'gray',
        StatusesEnum::COMPLETED => 'success', // optional if you use COMPLETED elsewhere
        StatusesEnum::REPLIED => 'primary',   // optional
        StatusesEnum::OVERDUE => 'danger',    // optional
        default => 'secondary',
                    }),

               TextColumn::make('activity_date')
                    ->label('Activity Date')
                    ->date()
                    ->sortable(),

               TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),

               TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
                 SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                    ]),
            ])
            ->recordActions([
                  ViewAction::make(),
             EditAction::make(),

                   // ✅ Quick Action: Mark as Resolved
                Action::make('markResolved')
                    ->label('Mark as Resolved')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status !== 'resolved')
                    ->action(function ($record) {
                        $record->update(['status' => 'resolved']);
                    }),
               DeleteAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
 BulkActionGroup::make([
                  DeleteBulkAction::make(),

                   BulkAction::make('markAllResolved')
                        ->label('Mark Selected as Resolved')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update(['status' => 'resolved']);
                            }
                        }),
                ]),

            ]);
    }
}
