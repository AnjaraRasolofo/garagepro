<?php

namespace App\Enum;

enum QuoteStatus: string
{
    case DRAFT = 'DRAFT';
    case SENT = 'SENT';
    case ACCEPTED = 'ACCEPTED';
    case REFUSED = 'REFUSED';
    case EXPIRED = 'EXPIRED';
    case CANCELLED = 'CANCELLED';
}
