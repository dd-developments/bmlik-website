<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\Enums\ReservationStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(self::adminComponents());
    }

    /** Gebruik in je Resource::form() */
    public static function adminComponents(): array
    {
        return [
            Section::make('Reservatie')->schema([
                TextInput::make('title')->maxLength(200),
                Select::make('status')
                    ->options([
                        ReservationStatus::Pending->value => 'Pending',
                        ReservationStatus::Tentative->value => 'Tentative',
                        ReservationStatus::Approved->value => 'Approved',
                        ReservationStatus::Rejected->value => 'Rejected',
                        ReservationStatus::Canceled->value => 'Canceled',
                    ])->required(),
                DateTimePicker::make('start_at')->required(),
                DateTimePicker::make('end_at')->required()->after('start_at'),
                TextInput::make('timezone')->default('Europe/Brussels')->required(),
            ]),

            Section::make('Aanvrager')->schema([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone'),
                TextInput::make('attendees')->numeric()->minValue(1)->suffix('pers.'),
                Textarea::make('message')->columnSpanFull(),
            ]),

            Section::make('Sync')->schema([
                TextInput::make('google_event_id')->disabled()->label('Google Event ID'),
                DateTimePicker::make('synced_at')->disabled(),
                TextInput::make('google_calendar_id')->default(fn() => config('google-calendar.calendar_id')),
            ]),
        ];
    }

    /** ==== PUBLIEK (website) ==== */
    public static function publicComponents(): array
    {
        return [
            Grid::make(6)->schema([

                Grid::make(6)->schema([
                    DatePicker::make('date')
                        ->label('Datum *')
                        ->native(true)
                        ->required()
                        ->columnSpan(6)
                        ->extraAttributes(['class' => 'w-full']),

                    TimePicker::make('start_time')
                        ->label('Start (uur) *')
                        ->native(true)
                        ->seconds(false)
                        ->minutesStep(15)
                        ->required()
                        ->columnSpan(3)
                        ->extraAttributes(['class' => 'w-full']),

                    TimePicker::make('end_time')
                        ->label('Einde (uur) *')
                        ->native(true)
                        ->seconds(false)
                        ->minutesStep(15)
                        ->required()
                        ->helperText('Einduur moet na startuur liggen.')
                        ->columnSpan(3)
                        ->extraAttributes(['class' => 'w-full']),

                    // VOLLEDIGE BREEDTE
                    TextInput::make('name')
                        ->label('Naam *')
                        ->required()
                        ->maxLength(120)
                        ->columnSpan(6)
                        ->extraAttributes(['class' => 'w-full']),

                    // 1/2 + 1/2
                    TextInput::make('phone')
                        ->label('Telefoon')
                        ->maxLength(40)
                        ->columnSpan(3)
                        ->extraAttributes(['class' => 'w-full']),

                    TextInput::make('email')
                        ->label('E-mail *')
                        ->email()
                        ->required()
                        ->columnSpan(3)
                        ->extraAttributes(['class' => 'w-full']),

                    // VOLLEDIGE BREEDTE
                    RichEditor::make('message')
                        ->label('Opmerkingen')
                        ->placeholder('Beschrijf je activiteit, gewenste uren, technische noden…')
                        ->columnSpan(6)
                        ->extraAttributes(['class' => 'w-full'])
                        // smalle, veilige toolbar voor publiek:
                        ->disableToolbarButtons(['attachFiles', 'blockquote', 'codeBlock', 'h2', 'h3'])
                        ->toolbarButtons([
                            'bold', 'italic', 'underline', 'strike',
                            'bulletList', 'orderedList', 'link',
                            'attachFiles', 'blockquote', 'codeBlock',
                            'h2', 'h3', 'undo', 'redo', 'clearFormatting',
                        ]),
                ])
            ])
        ];
    }
}
