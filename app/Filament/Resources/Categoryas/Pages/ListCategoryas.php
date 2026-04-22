<?php

namespace App\Filament\Resources\Categoryas\Pages;

use App\Filament\Resources\Categoryas\CategoryaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryas extends ListRecords
{
    protected static string $resource = CategoryaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
