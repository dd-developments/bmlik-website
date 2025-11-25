<?php

namespace App\Services;

use App\Models\Reservation;
use Illuminate\Support\Carbon;
use Spatie\GoogleCalendar\Event;

class ReservationSyncService
{
    public function createOrUpdateGoogleEvent(Reservation $res, bool $asOption = false): Reservation
    {
        $title = ($asOption ? '[OPTIE] ' : '') . ($res->title ?: ('Reservatie Grote Zaal - ' . $res->name));

        if ($res->google_event_id) {
            // bijwerken
            $event = Event::find($res->google_event_id);
            if (!$event) {
                // terug aanmaken als hij verdwenen is
                return $this->createGoogleEvent($res, $asOption);
            }
        } else {
            // aanmaken
            return $this->createGoogleEvent($res, $asOption);
        }

        $event->name = $title;
        $event->startDateTime = Carbon::parse($res->start_at);
        $event->endDateTime   = Carbon::parse($res->end_at);
        $event->location = 'Grote Zaal, BMLIK, Gent, België';
        $event->description = $this->descriptionFor($res);
        $event->save();

        $res->google_event_id = $event->id;
        $res->synced_at = now();
        $res->save();

        return $res;
    }

    public function createGoogleEvent(Reservation $res, bool $asOption = false): Reservation
    {
        $event = new Event;
        $event->name = ($asOption ? '[OPTIE] ' : '') . ($res->title ?: ('Reservatie Grote Zaal - ' . $res->name));
        $event->startDateTime = Carbon::parse($res->start_at);
        $event->endDateTime   = Carbon::parse($res->end_at);
        $event->location = 'Grote Zaal, BMLIK, Gent, België';
        $event->description = $this->descriptionFor($res);
        $event->save();

        $res->google_event_id = $event->id;
        $res->synced_at = now();
        $res->save();

        return $res;
    }

    public function deleteGoogleEvent(Reservation $res): void
    {
        if (!$res->google_event_id) return;
        $event = Event::find($res->google_event_id);
        if ($event) $event->delete();

        $res->google_event_id = null;
        $res->synced_at = null;
        $res->save();
    }

    private function descriptionFor(Reservation $r): string
    {
        return "Naam: {$r->name}\nE-mail: {$r->email}\nTel: {$r->phone}\n\n"
            . "Van: {$r->start_at->timezone('Europe/Brussels')}\n"
            . "Tot: {$r->end_at->timezone('Europe/Brussels')}\n\n"
            . "Bericht:\n{$r->message}";
    }
}
