<?php

namespace App\Enums\SupportCenter;

use App\Concerns\HasEnum;

enum FeatureRequestType: string
{
    use HasEnum;

    case BUG_REPORT = 'bug_report';
    case NEW_MODULE = 'new_module';

    public static function translation(): string
    {
        return 'supportCenter.feature.types.';
    }

    public function color(): string
    {
        return match ($this) {
            FeatureRequestType::BUG_REPORT => 'danger',
            FeatureRequestType::NEW_MODULE => 'info',
        };
    }
}
