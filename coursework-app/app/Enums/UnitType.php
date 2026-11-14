<?php

namespace App\Enums;

enum UnitType: string
{
    case Mass = 'mass';
    case Volume = 'volume';
    case Count = 'count';
    case Length = 'length';

    public function baseUnit(): ?string
    {
        return match ($this) {
            self::Mass => 'g',
            self::Volume => 'ml',
            self::Length => 'cm',
            self::Count => null,
        };
    }
}
