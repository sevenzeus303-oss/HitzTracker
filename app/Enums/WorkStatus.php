<?php

namespace App\Enums;

enum WorkStatus: string
{
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Valid',
            self::Rejected => 'Tidak Valid',
        };
    }
}
