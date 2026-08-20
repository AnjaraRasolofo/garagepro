<?php 

namespace App\Enum;

enum RepairStatus: string
{
    case DRAFT = 'draft';
    case WAITING_PARTS = 'waiting_parts';
    case IN_PROGRESS = 'in_progress';
    case PAUSED = 'paused';
    case COMPLETED = 'completed';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
}