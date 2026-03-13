<?php

namespace App\Filament\Resources\TradeItems\Pages;

use App\Filament\Resources\TradeItems\TradeItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTradeItem extends EditRecord
{
    protected static string $resource = TradeItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
