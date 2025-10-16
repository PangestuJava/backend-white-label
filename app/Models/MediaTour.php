<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MediaTour extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'tour_id',
        'image'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('MediaTour')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
