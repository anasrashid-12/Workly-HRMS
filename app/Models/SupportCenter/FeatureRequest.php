<?php

namespace App\Models\supportCenter;

use App\Concerns\HasFilter;
use App\Concerns\HasMeta;
use App\Concerns\HasParent;
use App\Concerns\HasUuid;
use App\Models\SupportCenter\FeatureRequestReply;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FeatureRequest extends Model
{
    use HasFactory, HasFilter, HasMeta, HasParent, HasUuid, LogsActivity;

    protected $table = 'feature_requests';

    protected $guarded = [];

    protected $casts = [
        'attachment' => 'array',
        'meta' => 'array',
        'config' => 'array',
    ];

    public function featureRequestReplies()
    {
        return $this->hasMany(FeatureRequestReply::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('feature_request')
            ->logAll()
            ->logExcept(['updated_at'])
            ->logOnlyDirty();
    }
}
