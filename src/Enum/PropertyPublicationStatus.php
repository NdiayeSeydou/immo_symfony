<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Cycle de vie d'une annonce : soumise par un membre, visible une fois validée par l'admin.
 */
enum PropertyPublicationStatus: string
{
    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';
}
