<?php

namespace App\Enums\SupportCenter;

use App\Concerns\HasEnum;
use App\Contracts\HasColor;

enum FeatureRequestStatus: string implements HasColor
{
    use HasEnum;

    case PENDING = 'pending';
    case CHECKED = 'checked';
    case REJECTED = 'rejected';

    public static function translation(): string
    {
        return 'supportCenter.feature.statuses.';
    }

    public function color(): string
    {
        return match ($this) {
            FeatureRequestStatus::PENDING => 'warning',
            FeatureRequestStatus::CHECKED => 'success',
            FeatureRequestStatus::REJECTED => 'danger',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
