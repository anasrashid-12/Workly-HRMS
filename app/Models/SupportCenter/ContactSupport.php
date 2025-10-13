<?php

namespace App\Models\SupportCenter;

use App\Concerns\HasFilter;
use App\Concerns\HasMeta;
use App\Concerns\HasParent;
use App\Concerns\HasUuid;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ContactSupport extends Model
{
    use HasFactory, HasFilter, HasMeta, HasParent, HasUuid, LogsActivity;

    protected $table = 'contact_supports';

    protected $guarded = [];

    protected $casts = [
        'attachment' => 'array',
        'meta' => 'array',
        'config' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function messages()
    {
        return $this->hasMany(ContactSupportMessage::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('contact_supports')
            ->logAll()
            ->logExcept(['updated_at'])
            ->logOnlyDirty();
    }
}
