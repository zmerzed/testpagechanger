<?php

namespace App\Enums;

enum RoleEnum: string
{
    case REGULAR = 'regular';
    case ADMIN = 'admin';
    case SUPER_ADMIN = 'super-admin';
}
