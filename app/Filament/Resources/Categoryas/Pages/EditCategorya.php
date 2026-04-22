<?php

namespace App\Filament\Resources\Categoryas\Pages;

use App\Filament\Resources\Categoryas\CategoryaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategorya extends EditRecord
{
    protected static string $resource = CategoryaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
