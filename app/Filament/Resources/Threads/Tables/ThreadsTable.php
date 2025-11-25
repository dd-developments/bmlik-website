<?php

namespace App\Filament\Resources\Threads\Tables;

use App\Models\Forum\Thread;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ThreadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('title')->sortable()->searchable()->limit(60),
                TextColumn::make('category.title')->label('Category')->sortable()->toggleable(),
                TextColumn::make('author.name')->label('Author')->sortable()->toggleable(),
                IconColumn::make('pinned')->boolean(),
                IconColumn::make('locked')->boolean(),
                TextColumn::make('last_posted_at')->label('Last activity')->dateTime()->since()->sortable(),
            ])
            ->filters([
                Filter::make('pinned')->query(fn (Builder $q) => $q->where('pinned', true)),
                Filter::make('locked')->query(fn (Builder $q) => $q->where('locked', true)),
            ])
            ->recordActions([
                Action::make('toggle_pin')
                    ->label(fn (Thread $r) => $r->pinned ? 'Unpin' : 'Pin')
                    ->icon(fn (Thread $r) => $r->pinned ? 'heroicon-o-arrow-down' : 'heroicon-o-arrow-up')
                    ->action(fn (Thread $r) => $r->update(['pinned' => ! $r->pinned])),
                Action::make('toggle_lock')
                    ->label(fn (Thread $r) => $r->locked ? 'Unlock' : 'Lock')
                    ->icon(fn (Thread $r) => $r->locked ? 'heroicon-o-lock-open' : 'heroicon-o-lock-closed')
                    ->action(fn (Thread $r) => $r->update(['locked' => ! $r->locked])),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('pin_selected')->action(fn ($recs) => $recs->each->update(['pinned' => true])),
                    BulkAction::make('unpin_selected')->action(fn ($recs) => $recs->each->update(['pinned' => false])),
                    BulkAction::make('lock_selected')->action(fn ($recs) => $recs->each->update(['locked' => true])),
                    BulkAction::make('unlock_selected')->action(fn ($recs) => $recs->each->update(['locked' => false])),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
