<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class Dashboard extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
