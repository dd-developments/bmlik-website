<?php

namespace App\Filament\Resources\Reservations\Tables;

use App\Models\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\ReservationSyncService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('start_at')->dateTime('Y-m-d H:i')->sortable()->searchable(),
                TextColumn::make('end_at')->dateTime('Y-m-d H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'tentative' => 'info',
                        'approved'  => 'success',
                        'rejected'  => 'danger',
                        'canceled'  => 'gray',
                        default     => 'gray',
                    }),
                TextColumn::make('synced_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(
                    collect(ReservationStatus::cases())->mapWithKeys(fn($c) => [$c->value => ucfirst($c->value)])->all()
                ),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                Action::make('approveAndSync')
                    ->label('Approve + Sync')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Reservation $record) {
                        $record->status = ReservationStatus::Approved;
                        $record->save();

                        app(ReservationSyncService::class)->createOrUpdateGoogleEvent($record, false);
                        Notification::make()->title('Goedgekeurd en gesynchroniseerd')->success()->send();
                    }),
                Action::make('tentativeSync')
                    ->label('Optie plaatsen')
                    ->icon('heroicon-m-clock')
                    ->color('warning')
                    ->action(function (Reservation $record) {
                        $record->status = ReservationStatus::Tentative;
                        $record->save();

                        app(ReservationSyncService::class)->createOrUpdateGoogleEvent($record, true);
                        Notification::make()->title('Optie geplaatst in Google Calendar')->success()->send();
                    }),
                Action::make('removeFromGoogle')
                    ->label('Verwijder uit Google')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Reservation $r) => filled($r->google_event_id))
                    ->action(function (Reservation $record) {
                        app(ReservationSyncService::class)->deleteGoogleEvent($record);
                        Notification::make()->title('Event verwijderd uit Google')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
