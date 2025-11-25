<?php

namespace App\Models;

use App\Models\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'start_at', 'end_at', 'timezone',
        'name', 'email', 'phone', 'message',
        'status', 'google_event_id', 'google_calendar_id', 'synced_at',
        'consent_contact', 'attendees', 'estimated_price_cents', 'source', 'created_by_ip',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'synced_at' => 'datetime',
        'status' => ReservationStatus::class,
        'consent_contact' => 'bool',
    ];

    // Overlap-scope voor conflictchecks
    public function scopeOverlapping($q, $start, $end)
    {
        return $q->where(function ($q) use ($start, $end) {
            $q->where('start_at', '<', $end)
                ->where('end_at', '>', $start);
        })->whereNotIn('status', [ReservationStatus::Rejected->value, ReservationStatus::Canceled->value]);
    }

    public function getDurationMinutesAttribute(): int
    {
        return $this->end_at->diffInMinutes($this->start_at);
    }
}
