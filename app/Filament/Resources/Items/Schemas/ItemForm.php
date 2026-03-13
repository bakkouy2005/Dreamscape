<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')->label('Name')->required(),
                \Filament\Forms\Components\Textarea::make('description')->label('Description')->required(),
                \Filament\Forms\Components\Select::make('item_type')
                    ->label('Type')
                    ->options([
                        'weapon' => 'Weapon',
                        'armor' => 'Armor',
                        'potion' => 'Potion',
                        'accessory' => 'Accessory',
                        'misc' => 'Misc',
                    ])
                    ->required(),
                \Filament\Forms\Components\TextInput::make('rarity')->label('Rarity')->required(),
                \Filament\Forms\Components\TextInput::make('required_level')->label('Required Level')->numeric()->required(),
                \Filament\Forms\Components\TextInput::make('power')->label('Power')->numeric()->required(),
                \Filament\Forms\Components\TextInput::make('speed')->label('Speed')->numeric()->required(),
                \Filament\Forms\Components\TextInput::make('durability')->label('Durability')->numeric()->required(),
                \Filament\Forms\Components\TextInput::make('magic_properties')->label('Magic Properties')->required(),
            ]);
    }
}
