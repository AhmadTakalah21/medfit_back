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

    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('enums.pending'),
            self::ACTIVE => __('enums.active'),
            self::INACTIVE => __('enums.inactive'),
            self::EXPIRED => __('enums.expired'),
            self::NONE => __('enums.none'),
        };
    }

    public static function fromValue($value)
    {
        return self::from($value)->label();
    }
}
