<?php

namespace App\Filament\Resources\UserItems\Pages;

use App\Filament\Resources\UserItems\UserItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserItems extends ListRecords
{
    protected static string $resource = UserItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
