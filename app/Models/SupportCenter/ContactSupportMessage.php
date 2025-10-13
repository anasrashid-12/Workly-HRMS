<?php

namespace App\Models\SupportCenter;

use App\Concerns\HasFilter;
use App\Concerns\HasMeta;
use App\Concerns\HasParent;
use App\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ContactSupportMessage extends Model
{
    use HasFactory, HasFilter, HasMeta, HasParent, HasUuid, LogsActivity;

    protected $table = 'contact_support_messages';

    protected $guarded = [];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('contact_support_messages')
            ->logAll()
            ->logExcept(['updated_at'])
            ->logOnlyDirty();
    }
}
