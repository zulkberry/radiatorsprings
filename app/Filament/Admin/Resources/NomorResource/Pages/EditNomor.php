<?php

namespace App\Filament\Admin\Resources\NomorResource\Pages;

use App\Filament\Admin\Resources\NomorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNomor extends EditRecord
{
    protected static string $resource = NomorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
