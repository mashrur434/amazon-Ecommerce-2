<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                FileUpload::make('image')
                    ->image()
                    ->directory('products')
                    ->disk('public')
                    ->required(),

                TextInput::make('name')
                    ->required(),

                

                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('Price') // ✅ fixed
                    ->required()
                    ->numeric(),
                    
                
                
                TextColumn::make('finasell')
                ->label('Sales')
                 ->sortable()
                ->formatStateUsing(fn ($state) => $state ?? 0)
                ->sortable(),

                TextInput::make('quantity')
                    ->required()
                    ->numeric(),

                Section::make('Relations')           // Changed title to simple & clean
                    ->description('Select category and brand for this product')
                    ->schema([

                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                            

                        Select::make('brands_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('type_id')   // ✅ must match DB column
                            ->label('Type')
                            ->relationship('type', 'name') // relation + column
                            ->searchable()
                            ->preload()
                            ->required(),    
                            
                    ])
                    ->columns(2),

            ]);
    }
}

