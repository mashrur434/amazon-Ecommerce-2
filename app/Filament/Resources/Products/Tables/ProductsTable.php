<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->square(),
                 TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('Price')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('ratings_avg_rating')
               ->label('Rating')
                ->formatStateUsing(fn ($state) =>
               $state ? number_format($state, 1).' ⭐' : 'No ratings'
               ), 
                 
                 // 🔥 Sales (Most Popular)
            TextColumn::make('finasell')
                ->label('Sales')
                ->sortable()
                ->badge()
                ->color(fn ($state) => $state > 50 ? 'success' : 'warning'),
                 
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                 TextColumn::make('category.name') // 🔥 relation
                    ->label('Category')
                    ->sortable(),

                TextColumn::make('brand.name') // 🔥 relation
                    ->label('Brand')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
