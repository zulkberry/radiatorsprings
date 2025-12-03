<?php

namespace App\Filament\Admin\Resources\NomorResource\Pages;

use App\Filament\Admin\Resources\NomorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNomors extends ListRecords
{
    protected static string $resource = NomorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
