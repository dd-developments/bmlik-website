<?php

namespace App\Livewire;

use App\Filament\Resources\Reservations\Schemas\ReservationForm;
use App\Mail\ReservationNewAdmin;
use App\Mail\ReservationReceived;
use App\Models\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\ReservationSyncService;
use Carbon\CarbonImmutable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class ReservationPublicForm extends Component implements HasForms
{
    use InteractsWithForms;

    public array $data = [
        // Datum & uren
        'date' => '',     // Y-m-d
        'start_time' => '',     // HH:mm
        'end_time' => '',     // HH:mm

        // Aanvrager
        'name' => '',
        'email' => '',
        'phone' => '',

        // Optioneel
        'message' => '',     // altijd string houden
    ];

    public string $tz = 'Europe/Brussels';

    public function mount(): void
    {
        // defaults zetten
        $this->data = array_merge($this->data, [
            'date' => now($this->tz)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '17:00',
            'name' => '',
            'email' => '',
            'phone' => '',
            'message' => $this->normalizeMessage($this->data['message'] ?? ''),
        ]);

        // Filament form vullen
        $this->form->fill($this->data);
    }


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components(ReservationForm::publicComponents()) // <-- hergebruik
            ->statePath('data');
    }

    /** vang arrays/objecten af, return string */
    private function normalizeMessage(mixed $raw): string
    {
        // Als het al een string is: klaar.
        if (is_string($raw)) {
            return $raw;
        }

        // Scalars & null
        if (is_null($raw)) return '';
        if (is_bool($raw)) return $raw ? '1' : '0';
        if (is_int($raw) || is_float($raw)) return (string)$raw;

        // Object met __toString
        if (is_object($raw)) {
            return method_exists($raw, '__toString') ? (string)$raw : '';
        }

        // Array: probeer een string uit bekende sleutels of index 0 te halen
        if (is_array($raw)) {
            $candidates = [
                data_get($raw, 'value'),
                data_get($raw, 'content'),
                array_key_exists(0, $raw) ? $raw[0] : null,
            ];

            foreach ($candidates as $c) {
                if (is_string($c)) {
                    return $c;
                }
            }

            // Geen bruikbare string gevonden → leeg
            return '';
        }

        // Fallback
        return '';
    }

    /** als data.message ooit als array binnenkomt bij updates, zet terug naar string */
    public function updatedData($value, $key): void
    {
        if ($key === 'message' || str_starts_with($key, 'message.')) {
            $this->data['message'] = $this->normalizeMessage($this->data['message'] ?? '');
        }
    }

    public function render()
    {
        $this->data['message'] = $this->normalizeMessage($this->data['message'] ?? '');
        return view('livewire.reservation-public-form');
    }

    public function submit(ReservationSyncService $sync)
    {
        // Validatie incl. logische checks
        $date = $this->data['date'] ?? null;
        $start = $this->data['start_time'] ?? null;
        $end = $this->data['end_time'] ?? null;

        if (!$date || !$start || !$end) {
            throw ValidationException::withMessages(['data.date' => 'Kies datum en uren.']);
        }

        $startAt = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$date} {$start}", $this->tz);
        $endAt = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$date} {$end}", $this->tz);

        if ($startAt === false || $endAt === false || $endAt->lessThanOrEqualTo($startAt)) {
            throw ValidationException::withMessages(['data.end_time' => 'Einduur moet later zijn dan startuur.']);
        }

        // lokale overlap
        if (Reservation::overlapping($startAt, $endAt)->exists()) {
            throw ValidationException::withMessages(['data.start_time' => 'Dit tijdslot is bezet.']);
        }
        $messageHtml = $this->data['message'] ?? null;
        $safeMessage = $messageHtml
            ? Str::of($messageHtml)->stripTags('<p><br><strong><em><u><ul><ol><li><a>')
                ->toString()
            : null;

        // maak reservatie
        $res = Reservation::create([
            'uuid' => (string)Str::uuid(),
            'title' => 'Reservatie Grote Zaal - ' . $this->data['name'],
            'start_at' => $startAt,
            'end_at' => $endAt,
            'timezone' => $this->tz,
            'name' => $this->data['name'],
            'email' => $this->data['email'],
            'phone' => $this->data['phone'] ?? null,
            'message' => $safeMessage,
            'status' => ReservationStatus::Pending,
            'google_calendar_id' => config('google-calendar.calendar_id'),
            'created_by_ip' => request()->ip(),
        ]);

        // mails
        try {
            Mail::to($res->email)->queue(new ReservationReceived($res));
            Mail::to(env('ADMIN_NOTIFICATIONS_EMAIL'))->queue(new ReservationNewAdmin($res));
        } catch (Throwable $e) {
            Mail::to($res->email)->send(new ReservationReceived($res));
            Mail::to(env('ADMIN_NOTIFICATIONS_EMAIL'))->send(new ReservationNewAdmin($res));
        }

        // optioneel: meteen OPTIE in Google plaatsen
        try {
            $sync->createOrUpdateGoogleEvent($res, true);
            $res->status = ReservationStatus::Tentative;
            $res->save();
        } catch (Throwable $e) {
            // stil laten falen; admin kan later syncen
        }

        session()->flash('status', 'success');
        $this->data = [
            'date' => now($this->tz)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '17:00',
            'name' => '',
            'email' => '',
            'phone' => '',
            'message' => '',
        ];

        $this->form->fill($this->data);

// UI-events

        $this->dispatch('booking:close', id: 'bookingDialog');
    }
}
