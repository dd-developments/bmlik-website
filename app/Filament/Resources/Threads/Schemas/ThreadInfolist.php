<?php

namespace App\Filament\Resources\Threads\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ThreadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('category.title')->label('Category'),
                TextEntry::make('author.name')->label('Author'),
                IconEntry::make('pinned')->boolean(),
                IconEntry::make('locked')->boolean(),
                TextEntry::make('last_posted_at')->dateTime()->label('Last activity'),
                TextEntry::make('created_at')->dateTime()->label('Created'),
                TextEntry::make('updated_at')->dateTime()->label('Updated'),
            ]);
    }
}
