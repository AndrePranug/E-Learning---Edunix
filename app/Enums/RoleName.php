<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Mentor = 'mentor';
    case Buyer = 'buyer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Mentor => 'Mentor',
            self::Buyer => 'Pembeli',
        };
    }
}
