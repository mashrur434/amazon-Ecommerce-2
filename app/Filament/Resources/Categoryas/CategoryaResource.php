<?php

namespace App\Filament\Resources\Categoryas;

use App\Filament\Resources\Categoryas\Pages\CreateCategorya;
use App\Filament\Resources\Categoryas\Pages\EditCategorya;
use App\Filament\Resources\Categoryas\Pages\ListCategoryas;
use App\Filament\Resources\Categoryas\Schemas\CategoryaForm;
use App\Filament\Resources\Categoryas\Tables\CategoryasTable;
use App\Models\Categorya;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CategoryaResource extends Resource
{
    protected static ?string $model = Categorya::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Categorya';

    public static function form(Schema $schema): Schema
    {
        return CategoryaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategoryas::route('/'),
            'create' => CreateCategorya::route('/create'),
            'edit' => EditCategorya::route('/{record}/edit'),
        ];
    }
}
