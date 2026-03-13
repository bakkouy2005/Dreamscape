<?php

namespace App\Filament\Resources\TradeItems\Pages;

use App\Filament\Resources\TradeItems\TradeItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTradeItems extends ListRecords
{
    protected static string $resource = TradeItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
