<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TourTransaction extends Model
{
    use HasFactory;

    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'tour_id',
        'ticket_tour_id',
        'ticket_tour_promotion_id',
        'tour_voucher_id',
        'type',
        'booking_status',
        'code_booking',
        'total_ticket',
        'total_price',
        'total_before_promo',
        'total_after_promo',
        'total_tax',
        'promo',
        'date_booking',
        'is_voucher',
        'is_checkout',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'total_before_promo' => 'decimal:2',
        'total_after_promo' => 'decimal:2',
        'total_tax' => 'decimal:2',
        'promo' => 'decimal:2',
        'is_voucher' => 'boolean',
        'is_checkout' => 'boolean',
        'date_booking' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TourTransaction')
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

    public function tourParticipants(): HasMany
    {
        return $this->hasMany(TourParticipant::class);
    }

    public function ticketTour(): BelongsTo
    {
        return $this->belongsTo(TicketTour::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'tour_transaction_id', 'id');
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourVoucher(): BelongsTo
    {
        return $this->belongsTo(TourVoucher::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
