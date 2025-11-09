<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('roles')
                    ->multiple() // 👈 This tells Filament it’s a many-to-many relationship
                    ->relationship(
                        name: 'roles',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('name', '!=', 'super_admin'),
                    )
                    ->preload() // optional: loads roles in advance to avoid AJAX
                    ->searchable() // optional: enables search in large role lists
                    ->required()
                    ->visible(fn($record) => !$record?->hasRole('super_admin')), // only show for non-super-admins
            ]);
    }
}
