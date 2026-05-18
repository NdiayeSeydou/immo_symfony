<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Réservation : en attente de validation admin, confirmée, refusée ou annulée.
 * Seules les réservations « actives » (pending, confirmed) bloquent le calendrier.
 */
enum BookingStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function blocksCalendar(): bool
    {
        return $this === self::Pending || $this === self::Confirmed;
    }
}
