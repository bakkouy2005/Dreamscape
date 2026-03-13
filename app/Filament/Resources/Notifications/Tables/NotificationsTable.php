<?php

namespace App\Filament\Resources\Notifications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class NotificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('user.email')->label('User')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('trade.id')->label('Trade'),
                \Filament\Tables\Columns\TextColumn::make('notification_type')->label('Type')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('message')->label('Message'),
                \Filament\Tables\Columns\TextColumn::make('is_read')->label('Read?')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'email'),
                \Filament\Tables\Filters\SelectFilter::make('notification_type')
                    ->options([
                        'trade_accepted' => 'Trade Accepted',
                        'trade_declined' => 'Trade Declined',
                        'system' => 'System',
                    ]),
                \Filament\Tables\Filters\SelectFilter::make('is_read')
                    ->options([
                        0 => 'Unread',
                        1 => 'Read',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
