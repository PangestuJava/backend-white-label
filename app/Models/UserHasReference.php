<?php

namespace App\Models;

use App\Models\UserDetail;
use App\Models\TopicReference;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserHasReference extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_detail_id',
        'topic_reference_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('UserHasReference')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function userDetail(): BelongsTo
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function topicReference(): BelongsTo
    {
        return $this->belongsTo(TopicReference::class, 'topic_reference_id');
    }
}
