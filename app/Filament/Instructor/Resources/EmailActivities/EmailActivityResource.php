<?php

namespace App\Filament\Instructor\Resources\EmailActivities;

use App\Filament\Instructor\Resources\EmailActivities\Pages\CreateEmailActivity;
use App\Filament\Instructor\Resources\EmailActivities\Pages\EditEmailActivity;
use App\Filament\Instructor\Resources\EmailActivities\Pages\ListEmailActivities;
use App\Filament\Instructor\Resources\EmailActivities\Schemas\EmailActivityForm;
use App\Filament\Instructor\Resources\EmailActivities\Tables\EmailActivitiesTable;
use App\Models\EmailActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EmailActivityResource extends Resource

{
    protected static ?string $model = EmailActivity::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count();
    }

    // 🎨 Make the badge color dynamic
    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        return $count > 0 ? 'danger' : 'success'; // red if pending, green if clear
    }





    public static function form(Schema $schema): Schema
    {
        return EmailActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailActivitiesTable::configure($table);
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
            'index' => ListEmailActivities::route('/'),
            'create' => CreateEmailActivity::route('/create'),
            'edit' => EditEmailActivity::route('/{record}/edit'),
        ];
    }
}
