<?php

namespace App\Enum;

enum ComplaintStatus: string
{
    case OPEN = 'OPEN';
    case INVESTIGATING = 'INVESTIGATING';
    case RESOLVED = 'RESOLVED';
    case REJECTED = 'REJECTED';
    case CLOSED = 'CLOSED';
}
