<?php

namespace App\Filament\Resources\Videos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use App\Models\Video;

class VideosTable
{
    public static function configure(Table $table): Table
    {
        return $table
              ->query(
                Video::query()->withAvg('vratings', 'vrating'))
            ->columns([
                TextColumn::make('title'),
                    
                

                ImageColumn::make('thumbnail')
                      ->label('Thumbnail')
                      ->disk('public')
                      ->square(),
                      
                    
                TextColumn::make('categorya.name')
                     ->label('Categorya'),
                    
                TextColumn::make('department.name')
                    ->label('Department'),

                    
                
                TextColumn::make('watches_count')
                ->counts('watches')
                ->label('Views')
                ->sortable(),
                TextColumn::make('vratings_avg_vrating')
    ->label('Avg Rating')
    ->sortable()
    ->formatStateUsing(fn ($state) =>
        $state ? number_format($state, 1) . ' ⭐' : 'No ratings'
    ),    
                    
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
