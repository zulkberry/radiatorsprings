<?php

namespace App\Filament\Admin\Resources\MagangResource\Pages;

use App\Filament\Admin\Resources\MagangResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMagang extends EditRecord
{
    protected static string $resource = MagangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
