<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketTourPromotion extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'tour_id',
        'ticket_tour_id',
        'type',
        'value',
        'price_before_promo_domestic',
        'price_before_promo_foreigner',
        'price_after_promo_domestic',
        'price_after_promo_foreigner',
        'quota',
        'date',
        'due_date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TicketTourPromotion')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function tours(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }

    // Relasi ke model TicketTour
    public function ticketTour(): BelongsTo
    {
        return $this->belongsTo(TicketTour::class, 'ticket_tour_id');
    }
}
