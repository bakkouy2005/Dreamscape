<?php

namespace App\Filament\Resources\Notifications\Schemas;

use Filament\Schemas\Schema;

class NotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'email')
                    ->required(),
                \Filament\Forms\Components\Select::make('trade_id')
                    ->label('Trade')
                    ->relationship('trade', 'id'),
                \Filament\Forms\Components\Select::make('notification_type')
                    ->label('Type')
                    ->options([
                        'trade_accepted' => 'Trade Accepted',
                        'trade_declined' => 'Trade Declined',
                        'system' => 'System',
                    ])
                    ->required(),
                \Filament\Forms\Components\TextInput::make('message')
                    ->label('Message')
                    ->required(),
                \Filament\Forms\Components\Select::make('is_read')
                    ->label('Read?')
                    ->options([
                        0 => 'Unread',
                        1 => 'Read',
                    ])
                    ->required(),
            ]);
    }
}
