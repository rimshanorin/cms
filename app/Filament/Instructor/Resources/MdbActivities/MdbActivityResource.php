<?php

namespace App\Filament\Instructor\Resources\MdbActivities;

use App\Filament\Instructor\Resources\MdbActivities\Pages\CreateMdbActivity;
use App\Filament\Instructor\Resources\MdbActivities\Pages\EditMdbActivity;
use App\Filament\Instructor\Resources\MdbActivities\Pages\ListMdbActivities;
use App\Filament\Instructor\Resources\MdbActivities\Schemas\MdbActivityForm;
use App\Filament\Instructor\Resources\MdbActivities\Tables\MdbActivitiesTable;
use App\Models\MdbActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MdbActivityResource extends Resource
{
    protected static ?string $model = MdbActivity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';
      protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';


    //    protected static ?string $navigationBadgeTooltip = 'Number of pending MDBs';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count();
    }

    public static function form(Schema $schema): Schema
    {
        return MdbActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MdbActivitiesTable::configure($table);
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
            'index' => ListMdbActivities::route('/'),
            'create' => CreateMdbActivity::route('/create'),
            'edit' => EditMdbActivity::route('/{record}/edit'),
        ];
    }
}
