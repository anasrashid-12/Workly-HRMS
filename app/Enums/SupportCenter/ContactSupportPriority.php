<?php

namespace App\Enums\SupportCenter;

use App\Concerns\HasEnum;

enum ContactSupportPriority: string
{
    use HasEnum;

    case NORMAL = 'normal';
    case URGENT = 'urgent';
    case MODERATE = 'moderate';

    public static function translation(): string
    {
        return 'supportCenter.contact.types.';
    }

    public function color(): string
    {
        return match ($this) {
            ContactSupportPriority::NORMAL => 'secondary',
            ContactSupportPriority::URGENT => 'info',
            ContactSupportPriority::MODERATE => 'success',
        };
    }
}
