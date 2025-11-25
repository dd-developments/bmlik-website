<?php

namespace App\Filament\Resources\Reservations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReservationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Reservatie')
                    ->components([
                        TextEntry::make('reference')->label('Ref.'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state) => match ($state) {
                                'pending' => 'warning',
                                'confirmed' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('start_at')->label('Start')->dateTime('d-m-Y H:i'),
                        TextEntry::make('end_at')->label('Einde')->dateTime('d-m-Y H:i'),
                        TextEntry::make('hall')->label('Zaal')->placeholder('Grote Zaal'),
                        TextEntry::make('price')->label('Prijs')->money('EUR', locale: 'nl'),
                    ]),

                Section::make('Aanvrager')
                    ->components([
                        TextEntry::make('customer_name')->label('Naam'),
                        TextEntry::make('customer_email')->label('E-mail')->copyable(),
                        TextEntry::make('customer_phone')->label('Telefoon'),
                        TextEntry::make('notes')->label('Opmerkingen')->columnSpanFull()->markdown(),
                    ]),

                Section::make('Bijlagen')
                    ->components([
                        ImageEntry::make('attachment_urls')
                            ->label('Uploads')
                            ->limitedRemainingText() // toont “…en X meer”
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
