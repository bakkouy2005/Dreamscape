<?php

namespace App\Filament\Resources\TradeItems;

use App\Filament\Resources\TradeItems\Pages\CreateTradeItem;
use App\Filament\Resources\TradeItems\Pages\EditTradeItem;
use App\Filament\Resources\TradeItems\Pages\ListTradeItems;
use App\Filament\Resources\TradeItems\Schemas\TradeItemForm;
use App\Filament\Resources\TradeItems\Tables\TradeItemsTable;
use App\Models\TradeItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TradeItemResource extends Resource
{
    protected static ?string $model = TradeItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TradeItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TradeItemsTable::configure($table);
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
            'index' => ListTradeItems::route('/'),
            'create' => CreateTradeItem::route('/create'),
            'edit' => EditTradeItem::route('/{record}/edit'),
        ];
    }
}
