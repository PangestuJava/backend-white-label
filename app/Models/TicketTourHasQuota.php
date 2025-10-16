<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketTourHasQuota extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'tour_id',
        'ticket_tour_id',
        'quota_domestic',
        'quota_foreigner',
        'price_domestic',
        'price_foreigner',
        'special_quota_domestic',
        'special_quota_foreigner',
        'special_price_domestic',
        'special_price_foreigner',
        'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TicketTourHasQuota')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function tours(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }

    public function ticketTour(): BelongsTo
    {
        return $this->belongsTo(TicketTour::class, 'ticket_tour_id');
    }

    public function tourTicketOverview(): HasOne
    {
        return $this->hasOne(TourTicketOverview::class, 'ticket_tour_id', 'ticket_tour_id');
    }
}
