<?php

namespace App\Enum;

enum StockMovementType: string
{
    case IN = 'in';
    case OUT = 'out';
    case ADJUSTMENT = 'adjustment';
    case RETURN = 'return';
    case LOSS = 'loss';
    case TRANSFER = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::IN => 'Entrée', self::OUT => 'Sortie', self::ADJUSTMENT => 'Ajustement',
            self::RETURN => 'Retour', self::LOSS => 'Perte', self::TRANSFER => 'Transfert',
        };
    }

    public function increasesStock(): bool { return in_array($this, [self::IN, self::RETURN], true); }
    public function decreasesStock(): bool { return in_array($this, [self::OUT, self::LOSS], true); }
}
