<?php

namespace App\Filament\Instructor\Resources\GdbActivities;

use App\Filament\Instructor\Resources\GdbActivities\Pages\CreateGdbActivity;
use App\Filament\Instructor\Resources\GdbActivities\Pages\EditGdbActivity;
use App\Filament\Instructor\Resources\GdbActivities\Pages\ListGdbActivities;
use App\Filament\Instructor\Resources\GdbActivities\Schemas\GdbActivityForm;
use App\Filament\Instructor\Resources\GdbActivities\Tables\GdbActivitiesTable;
use App\Models\GdbActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GdbActivityResource extends Resource
{
    protected static ?string $model = GdbActivity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-scale';
      protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';

           public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count();
    }

    /**
     * 🎨 Badge color — Red if pending, green if all completed
     */
    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        return $count > 0 ? 'danger' : 'success';
    }


    public static function form(Schema $schema): Schema
    {
        return GdbActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GdbActivitiesTable::configure($table);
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
            'index' => ListGdbActivities::route('/'),
            'create' => CreateGdbActivity::route('/create'),
            'edit' => EditGdbActivity::route('/{record}/edit'),
        ];
    }
}
