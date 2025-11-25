<?php

namespace App\Http\Controllers;

use App\Mail\ReservationNewAdmin;
use App\Mail\ReservationReceived;
use App\Models\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Spatie\GoogleCalendar\Event;
use Throwable;

class ReservationController extends Controller
{
    public function index()
    {
        $dir = public_path('images/zaal');
        $photos = collect(File::files($dir ?? ''))
            ->filter(fn($f) => preg_match('/\.(jpe?g|png|webp|avif)$/i', $f->getFilename()))
            ->sortBy(fn($f) => $f->getFilename()) // of ->sortByDesc(...) indien gewenst
            ->values()
            ->map(fn($f) => asset('images/zaal/' . $f->getFilename()))
            ->all();

        return view('zaal.index', compact('photos'));
    }

    /**
     * JSON feed voor FullCalendar.
     * Verwacht ?start=...&end=... (ISO) — FullCalendar stuurt dit automatisch mee.
     */
    public function events(Request $request)
    {
        $start = Carbon::parse($request->query('start', now()->startOfMonth()));
        $end = Carbon::parse($request->query('end', now()->endOfMonth()));

        // Haal events op uit Google Calendar (service account via spatie-config)
        $googleEvents = Event::get($start, $end);

        // Map naar FullCalendar formaat
        $events = $googleEvents->map(function (Event $e) {
            $start = Carbon::parse($e->startDateTime ?? $e->startDate);
            $end = Carbon::parse($e->endDateTime ?? $e->endDate);

            return [
                'id' => $e->id,
                'title' => $e->name ?? 'Bezet',
                'start' => $start->toIso8601String(),
                'end' => $end->toIso8601String(),
                'allDay' => isset($e->startDate) && !isset($e->startDateTime),
                'backgroundColor' => '#ef4444', // rood voor bezet
                'borderColor' => '#ef4444',
            ];
        });

        return response()->json($events);
    }

    /**
     * Maak een boeking: valideer, check conflicts, en maak evt. event in Google Calendar.
     */
    public function book(Request $request)
    {
        $data = $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $start = Carbon::parse($data['start'])->timezone('Europe/Brussels');
        $end = Carbon::parse($data['end'])->timezone('Europe/Brussels');

        // 1) Lokale conflictcheck (op basis van eigen reservaties)
        $localConflict = Reservation::overlapping($start, $end)->exists();
        if ($localConflict) {
            return back()->with('status', 'conflict')->withInput();
        }

        // 2) Maak lokale reservatie
        $res = Reservation::create([
            'uuid' => (string)Str::uuid(),
            'title' => 'Reservatie Grote Zaal - ' . $data['name'],
            'start_at' => $start,
            'end_at' => $end,
            'timezone' => 'Europe/Brussels',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => ReservationStatus::Pending, // of Tentative als je meteen een optie wil zetten
            'google_calendar_id' => config('google-calendar.calendar_id'),
            'created_by_ip' => $request->ip(),
        ]);

        // 3) (Optioneel) onmiddellijk “Tentative” event in Google als ‘optie’
        try {
            $existing = Event::get($start->copy()->subHour(), $end->copy()->addHour());
            $conflict = $existing->first(function (Event $e) use ($start, $end) {
                $es = Carbon::parse($e->startDateTime ?? $e->startDate);
                $ee = Carbon::parse($e->endDateTime ?? $e->endDate);
                return $start < $ee && $end > $es;
            });

            if (!$conflict) {
                $event = new Event;
                $event->name = '[OPTIE] ' . $res->title;
                $event->startDateTime = $start;
                $event->endDateTime = $end;
                $event->description = "Naam: {$res->name}\nE-mail: {$res->email}\nTel: {$res->phone}\n\nBericht:\n{$res->message}";
                $event->location = 'Grote Zaal, BMLIK, Gent, België';
                $event->save();

                $res->update([
                    'status' => ReservationStatus::Tentative,
                    'google_event_id' => $event->id,
                    'synced_at' => now(),
                ]);
            }
        } catch (Throwable $e) {
            // Falen van sync is niet fataal; admin kan later alsnog syncen
            // Log::warning($e->getMessage());
        }

        try {
            Mail::to($res->email)->queue(new ReservationReceived($res));
            Mail::to(config('mail.from.address', env('ADMIN_NOTIFICATIONS_EMAIL')))
                ->queue(new ReservationNewAdmin($res));
        } catch (Throwable $e) {
            // Als queue/mail faalt, val terug op sync zodat de gebruiker wél mail krijgt
            try {
                Mail::to($res->email)->send(new ReservationReceived($res));
                Mail::to(env('ADMIN_NOTIFICATIONS_EMAIL'))->send(new ReservationNewAdmin($res));
            } catch (Throwable $e2) {
                // loggen is genoeg; UI blijft een nette bevestiging geven
                // \Log::error($e2->getMessage());
            }
        }
        return redirect()->route('zaal.index')->with('status', 'success');
    }

    public function bookForm()
    {
        $dir = public_path('images/zaal');

        $photos = collect(File::files($dir ?? ''))
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp|avif)$/i', $f->getFilename()))
            ->sortBy(fn ($f) => $f->getFilename())
            ->map(fn ($f) => asset('images/zaal/' . $f->getFilename()))
            ->values();

        return view('zaal.book', compact('photos'));
    }
}
