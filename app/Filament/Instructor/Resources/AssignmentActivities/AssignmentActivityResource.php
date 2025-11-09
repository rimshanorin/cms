<?php

namespace App\Filament\Instructor\Resources\AssignmentActivities;

use App\Filament\Instructor\Resources\AssignmentActivities\Pages\CreateAssignmentActivity;
use App\Filament\Instructor\Resources\AssignmentActivities\Pages\EditAssignmentActivity;
use App\Filament\Instructor\Resources\AssignmentActivities\Pages\ListAssignmentActivities;
use App\Filament\Instructor\Resources\AssignmentActivities\Schemas\AssignmentActivityForm;
use App\Filament\Instructor\Resources\AssignmentActivities\Tables\AssignmentActivitiesTable;
use App\Models\AssignmentActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AssignmentActivityResource extends Resource
{
    protected static ?string $model = AssignmentActivity::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string | UnitEnum | null $navigationGroup = 'Instructor Activities';


    public static function getNavigationBadge(): ?string

    {
        // Example: show count of pending assignments
        return (string) AssignmentActivity::where('status', 'pending')->count();
    }


    // Optional: you can color it
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning'; // choices: 'primary', 'success', 'danger', 'warning', etc.
    }

    public static function form(Schema $schema): Schema
    {
        return AssignmentActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssignmentActivitiesTable::configure($table);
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
            'index' => ListAssignmentActivities::route('/'),
            'create' => CreateAssignmentActivity::route('/create'),
            'edit' => EditAssignmentActivity::route('/{record}/edit'),
        ];
    }
}
