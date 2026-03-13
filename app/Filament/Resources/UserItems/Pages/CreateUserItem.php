<?php

namespace App\Filament\Resources\UserItems\Pages;

use App\Filament\Resources\UserItems\UserItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserItem extends CreateRecord
{
    protected static string $resource = UserItemResource::class;
}
