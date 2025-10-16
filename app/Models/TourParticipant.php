<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourParticipant extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'uuid',
        'user_id',
        'tour_id',
        'ticket_tour_id',
        'tour_transaction_id',
        'ticket_tour_promotion_id',
        'tour_voucher_id',
        'price',
        'price_before_promo',
        'price_after_promo',
        'tax',
        'tax_value',
        'voucher',
        'price_voucher',
        'code',
        'type',
        'citizenship',
        'identity',
        'full_name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'ticket',
        'date_booking',
        'is_voucher',
        'is_checkout',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TourParticipant')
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticketTour()
    {
        return $this->belongsTo(TicketTour::class);
    }

    public function tourTransaction(): BelongsTo
    {
        return $this->belongsTo(TourTransaction::class);
    }

    public function ticketTourPromotion()
    {
        return $this->belongsTo(TicketTourPromotion::class);
    }

    public function tourVoucher()
    {
        return $this->belongsTo(TourVoucher::class);
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
