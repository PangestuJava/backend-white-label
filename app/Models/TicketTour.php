<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\HasSlug;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketTour extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'uuid',
        'tour_id',
        'type',
        'name',
        'quota_domestic',
        'quota_foreigner',
        'price_domestic',
        'price_foreigner',
        'dp',
        'min_purchase',
        'max_purchase',
        'description',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TicketTour')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    protected static function boot()
    {
        parent::boot();
        // Generate UUID before creating a new record
        static::creating(function ($model) {
            $model->uuid = Uuid::uuid4()->toString();
        });
    }

    public function tours(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }

    public function ticketTourHasQuotas(): HasMany
    {
        return $this->hasMany(TicketTourHasQuota::class);
    }

    public function ticketTourPromotions(): HasMany
    {
        return $this->hasMany(TicketTourPromotion::class, 'ticket_tour_id');
    }

    public function tourTransaction(): HasOne
    {
        return $this->hasOne(TourTransaction::class);
    }

    public function tourTicketOverview(): HasOne
    {
        return $this->hasOne(TourTicketOverview::class, 'ticket_tour_id');
    }
}
