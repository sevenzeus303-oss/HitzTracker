<?php

namespace App\Enums;

enum UserRole: string
{
    case Pengurus = 'pengurus';
    case Mahasiswa = 'mahasiswa';

    public function label(): string
    {
        return match ($this) {
            self::Pengurus => 'Pengurus',
            self::Mahasiswa => 'Mahasiswa',
        };
    }
}
