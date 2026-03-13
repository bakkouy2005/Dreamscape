<?php

namespace App\Filament\Resources\UserItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class UserItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('user.email')->label('User')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('item.name')->label('Item')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('quantity')->label('Quantity')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'email'),
                \Filament\Tables\Filters\SelectFilter::make('item_id')
                    ->relationship('item', 'name'),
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
