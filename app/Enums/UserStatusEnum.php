<?php

namespace App\Enums;

enum UserStatusEnum: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
        // case APPROVED = 'approved';
    case EXPIRED = 'expired';
    case NONE = 'none';
}
