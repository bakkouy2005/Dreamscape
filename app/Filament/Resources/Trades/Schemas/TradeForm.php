<?php

namespace App\Filament\Resources\Trades\Schemas;

use Filament\Schemas\Schema;

class TradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('sender_id')
                    ->label('Sender')
                    ->relationship('sender', 'email')
                    ->required(),
                \Filament\Forms\Components\Select::make('receiver_id')
                    ->label('Receiver')
                    ->relationship('receiver', 'email')
                    ->required(),
                \Filament\Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Accepted',
                        'declined' => 'Declined',
                    ])
                    ->required(),
            ]);
    }
}
