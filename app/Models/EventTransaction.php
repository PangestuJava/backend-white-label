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

class EventTransaction extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'guest_token',
        'channel_setting_id',
        'fee_id',
        'event_id',
        'event_voucher_id',
        'voucher_name',
        'code_booking',
        'total_before_promo',
        'total_after_promo',
        'total_price',
        'total_voucher',
        'total_tax',
        'total_fee',
        'total_real_pg',
        'total_pg',
        'total',
        'is_voucher',
        'is_checkout',
        'is_free',
        'is_mdr_customer',
        'is_group',
        'free_ticket'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('EventTransaction')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    protected $casts = [
        'is_voucher' => 'boolean',
        'is_checkout' => 'boolean',
        'is_free' => 'boolean',
        'is_mdr_customer' => 'boolean',
        'is_group' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        // Generate UUID before creating a new record
        static::creating(function ($model) {
            $model->uuid = Uuid::uuid4()->toString();
        });
    }

    public function transactions(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function eventVoucher(): BelongsTo
    {
        return $this->belongsTo(EventVoucher::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fee(): BelongsTo
    {
        return $this->belongsTo(Fee::class);
    }

    public function channelSetting(): BelongsTo
    {
        return $this->belongsTo(ChannelSetting::class);
    }
}
