<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                    TextInput::make('title')
                        ->required()->maxLength(150),
                    Textarea::make('description')
                        ->rows(3)->columnSpanFull(),
                    TextInput::make('color')
                        ->label('Hex color')->maxLength(7)
                        ->helperText('Bijv. #E5E7EB'),
                    Toggle::make('is_private')->label('Private'),
                    Select::make('parent_id')
                        ->label('Parent')->relationship('parent', 'title')
                        ->searchable()->preload()->nullable(),
                   ])->columns(2);
    }
}
