<?php

namespace App\Filament\Resources\Items\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('name')->label('Name')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('description')->label('Description'),
                \Filament\Tables\Columns\TextColumn::make('item_type')->label('Type')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('rarity')->label('Rarity')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('required_level')->label('Required Level')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('power')->label('Power')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('speed')->label('Speed')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('durability')->label('Durability')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('magic_property')->label('Magic Property'),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('item_type'),
                \Filament\Tables\Filters\SelectFilter::make('rarity'),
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
