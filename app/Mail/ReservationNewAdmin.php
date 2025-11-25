<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationNewAdmin extends Mailable implements ShouldQueue
{

    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function build()
    {
        return $this->subject('Nieuwe reservatieaanvraag — Grote Zaal')
            ->markdown('emails.reservations.admin_new', [
                'res' => $this->reservation,
            ]);
    }
}
