<?php

namespace App\Filament\Admin\Resources\TesPsikologiResource\Pages;

use App\Filament\Admin\Resources\TesPsikologiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTesPsikologi extends EditRecord
{
    protected static string $resource = TesPsikologiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
