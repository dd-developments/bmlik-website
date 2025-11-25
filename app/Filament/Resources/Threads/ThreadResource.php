<?php

namespace App\Filament\Resources\Threads;

use App\Filament\Resources\Threads\Pages\CreateThread;
use App\Filament\Resources\Threads\Pages\EditThread;
use App\Filament\Resources\Threads\Pages\ListThreads;
use App\Filament\Resources\Threads\Pages\ViewThread;
use App\Filament\Resources\Threads\RelationManagers\PostsRelationManager;
use App\Filament\Resources\Threads\Schemas\ThreadForm;
use App\Filament\Resources\Threads\Schemas\ThreadInfolist;
use App\Filament\Resources\Threads\Tables\ThreadsTable;
use App\Models\Forum\Thread;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ThreadResource extends Resource
{
    protected static ?string $model = Thread::class;
    protected static string|null|\UnitEnum $navigationGroup = 'Forum';
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $recordTitleAttribute = 'title';
    protected static ?int $navigationSort = 11;


    public static function form(Schema $schema): Schema
    {
        return ThreadForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ThreadInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ThreadsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PostsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListThreads::route('/'),
            'create' => CreateThread::route('/create'),
            'view' => ViewThread::route('/{record}'),
            'edit' => EditThread::route('/{record}/edit'),
        ];
    }
}
