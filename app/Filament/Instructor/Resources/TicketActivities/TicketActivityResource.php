<?php

namespace App\Filament\Instructor\Resources\TicketActivities;

use App\Filament\Instructor\Resources\TicketActivities\Pages\CreateTicketActivity;
use App\Filament\Instructor\Resources\TicketActivities\Pages\EditTicketActivity;
use App\Filament\Instructor\Resources\TicketActivities\Pages\ListTicketActivities;
use App\Filament\Instructor\Resources\TicketActivities\Schemas\TicketActivityForm;
use App\Filament\Instructor\Resources\TicketActivities\Tables\TicketActivitiesTable;
use App\Models\TicketActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TicketActivityResource extends Resource
{
    protected static ?string $model = TicketActivity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-ticket';
      protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';

        //  protected static ?string $navigationBadgeTooltip = 'Total ticket activities recorded';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return TicketActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TicketActivitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTicketActivities::route('/'),
            'create' => CreateTicketActivity::route('/create'),
            'edit' => EditTicketActivity::route('/{record}/edit'),
        ];
    }
}
