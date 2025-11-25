<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('thread_id')
                    ->relationship('thread', 'title')->searchable()->preload()->required(),
                Select::make('author_id')
                    ->relationship('author', 'name')->searchable()->preload()->required(),
                RichEditor::make('content')
                    ->required()->columnSpanFull()->maxLength(50000),
            ]);
    }
}
