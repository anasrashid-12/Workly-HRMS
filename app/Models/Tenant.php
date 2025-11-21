<?php

namespace App\Models;

use App\Casts\DateCast;
use App\Concerns\HasMeta;
use App\Concerns\HasUuid;
use App\Concerns\HasFilter;
use App\Enums\TenantStatus;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\supportCenter\FeatureRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenant extends Model
{
  use HasFactory, HasFilter, HasMeta, HasUuid, LogsActivity;

  protected $fillable = [];

  protected $primaryKey = 'id';

  protected $table = 'tenants';

  protected $casts = [
    'expiry_date' => DateCast::class,
    'status' => TenantStatus::class,
    'is_trial' => 'boolean',
    'meta' => 'array',
    'address' => 'array',
    'plan_details' => 'array',
  ];

  public function plan(): BelongsTo
  {
    return $this->belongsTo(Plan::class);
  }

  public function subscriptions(): HasMany
  {
    return $this->hasMany(Subscription::class);
  }

  public function getActivitylogOptions(): LogOptions
  {
    return LogOptions::defaults()
      ->useLogName('tenant')
      ->logAll()
      ->logExcept(['updated_at'])
      ->logOnlyDirty();
  }

  public function featureRequests(): HasMany
  {
    return $this->hasMany(FeatureRequest::class);
  }

  public function scopeWithActivePlanId(Builder $query)
  {
    $query->addSelect([
      'active_plan_id' => Subscription::select('plan_id')
        ->whereColumn('tenant_id', 'tenants.id')
        ->where('status', '=', 1)
        ->where('start_date', '<=', today()->toDateString())
        ->orderBy('created_at', 'desc')
        ->limit(1),
    ]);
  }
}
