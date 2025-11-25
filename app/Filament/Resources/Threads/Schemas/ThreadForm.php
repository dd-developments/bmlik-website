<?php

namespace App\Filament\Resources\Threads\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ThreadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(200),
                Select::make('category_id')
                    ->relationship('category', 'title')->searchable()->preload()->required(),
                Select::make('author_id')
                    ->relationship('author', 'name')->searchable()->preload()->required(),
                Toggle::make('pinned'),
                Toggle::make('locked'),
            ]);
    }
}
