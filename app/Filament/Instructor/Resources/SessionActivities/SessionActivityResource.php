<?php

namespace App\Filament\Instructor\Resources\SessionActivities;

use App\Filament\Instructor\Resources\SessionActivities\Pages\CreateSessionActivity;
use App\Filament\Instructor\Resources\SessionActivities\Pages\EditSessionActivity;
use App\Filament\Instructor\Resources\SessionActivities\Pages\ListSessionActivities;
use App\Filament\Instructor\Resources\SessionActivities\Schemas\SessionActivityForm;
use App\Filament\Instructor\Resources\SessionActivities\Tables\SessionActivitiesTable;
use App\Models\SessionActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SessionActivityResource extends Resource
{
    protected static ?string $model = SessionActivity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';


    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return SessionActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SessionActivitiesTable::configure($table);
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
            'index' => ListSessionActivities::route('/'),
            'create' => CreateSessionActivity::route('/create'),
            'edit' => EditSessionActivity::route('/{record}/edit'),
        ];
    }
}
