<?php

namespace App\Enums\SupportCenter;

use App\Concerns\HasEnum;
use App\Contracts\HasColor;

enum FeatureRequestStatus: string implements HasColor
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
        return 'supportCenter.feature.statuses.';
    }

    public function color(): string
    {
        return match ($this) {
            FeatureRequestStatus::PENDING => 'warning',
            FeatureRequestStatus::IN_PROGRESS => 'info',
            FeatureRequestStatus::SCHEDULED => 'info',
            FeatureRequestStatus::IN_QUEUE => 'info',
            FeatureRequestStatus::COMPLETED => 'success',
            FeatureRequestStatus::HOLD => 'secondary',
            FeatureRequestStatus::PLANED => 'secondary',
            FeatureRequestStatus::REJECTED => 'danger',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
