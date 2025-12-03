<?php

namespace App\Filament\Admin\Resources\AjukanTeachingFactoryResource\Pages;

use App\Filament\Admin\Resources\AjukanTeachingFactoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAjukanTeachingFactories extends ListRecords
{
    protected static string $resource = AjukanTeachingFactoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
