<?php

namespace App\Enum;

enum RolesEnum: string
{
    case ADMIN = 'Admin';
    case MANAGER = 'Manager';
    case USER = 'User';

    public static function values(): array
    {
        return array_map(fn($role) => $role->value, self::cases());
    }
}
