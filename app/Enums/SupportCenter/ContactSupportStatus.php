<?php

namespace App\Enums\SupportCenter;

use App\Concerns\HasEnum;
use App\Contracts\HasColor;

enum ContactSupportStatus: string implements HasColor
{
    use HasEnum;

    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case SCHEDULED = 'scheduled';
    case IN_QUEUE = 'in_queue';
    case COMPLETED = 'completed';
    case HOLD = 'hold';
    case PLANED = 'planed';
    case REJECTED = 'rejected';

    public static function translation(): string
    {
        return 'supportCenter.contact.statuses.';
    }

    public function color(): string
    {
        return match ($this) {
            ContactSupportStatus::PENDING => 'warning',
            ContactSupportStatus::IN_PROGRESS => 'info',
            ContactSupportStatus::SCHEDULED => 'info',
            ContactSupportStatus::IN_QUEUE => 'info',
            ContactSupportStatus::COMPLETED => 'success',
            ContactSupportStatus::HOLD => 'secondary',
            ContactSupportStatus::PLANED => 'secondary',
            ContactSupportStatus::REJECTED => 'danger',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
