<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('user_type_id')
                    ->label('User Type')
                    ->relationship('userType', 'type')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
            ]);
    }
}
