<?php

namespace App\Models\Enums;

enum ReservationStatus: String
{
    case Pending   = 'pending';
    case Tentative = 'tentative'; // optie geplaatst in Google, nog niet bevestigd
    case Approved  = 'approved';
    case Rejected  = 'rejected';
    case Canceled  = 'canceled';
}
