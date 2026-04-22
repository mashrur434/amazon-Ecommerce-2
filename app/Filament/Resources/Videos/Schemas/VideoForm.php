<?php

namespace App\Filament\Resources\Videos\Schemas;
use Filament\Schemas\Schema;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;


class VideoForm 
{
    public static function configure(Schema $schema): Schema
{
    
    
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Video Title')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->directory('videos/thumbnails')
                    ->disk('public')
                    ->nullable(),

                Select::make('categorya_id')
                    ->label('Categories')
                    ->relationship('categorya', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

               

                Select::make('department_id')
                    ->label('Department')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

           TextInput::make('avg_rating')
    ->disabled()
    ->dehydrated(false)
    ->formatStateUsing(fn ($record) =>
        $record?->vratings()->avg('vrating')
            ? number_format($record->vratings()->avg('vrating'), 1) . ' ⭐'
            : 'No ratings'
    ),
                FileUpload::make('video_path')
                    ->label('Upload Video')
                    ->disk('public')
                     ->directory('videos/files')
                     ->acceptedFileTypes(['video/mp4', 'video/mkv', 'video/webm'])
                     ->maxSize(102400) // 100MB (in KB)
                     ->nullable()
                
            ]);
    }
}