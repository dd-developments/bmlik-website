<?php

namespace App\Filament\Resources\Threads\RelationManagers;

use App\Filament\Resources\Posts\PostResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsRelationManager extends RelationManager
{
    protected static string $relationship = 'posts';

    protected static ?string $relatedResource = PostResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('author_id')
                ->relationship('author', 'name')->searchable()->preload()->required(),
            RichEditor::make('content')
                ->required()->columnSpanFull()->maxLength(50000),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'asc')
            ->columns([
                TextColumn::make('author.name')->label('Author')->sortable()->searchable(),
                TextColumn::make('content')->limit(80),
                TextColumn::make('created_at')->dateTime()->since()->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->toolbarActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->groupedBulkActions([
                DeleteBulkAction::make()
            ]);
    }
}
