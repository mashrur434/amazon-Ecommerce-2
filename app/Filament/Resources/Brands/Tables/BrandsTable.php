<?php
namespace App\Filament\Resources\BrandResource\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class BrandsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}