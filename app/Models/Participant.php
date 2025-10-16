<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participant extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'event_id',
        'user_id',
        'guest_token',
        'channel_setting_id',
        'fee_id',
        'class_id',
        'session_id',
        'session_promotion_id',
        'event_transaction_id',
        'event_voucher_id',
        'country_code',
        'class_name',
        'session_name',
        'voucher_name',
        'code',
        'domicile',
        'fullName',
        'email',
        'phone',
        'price_before_promo',
        'price_after_promo',
        'price',
        'voucher',
        'tax',
        'tax_value',
        'fee',
        'real_pg_fee',
        'pg_fee',
        'total',
        'is_free',
        'is_mdr_customer',
        'is_checkout',
        'is_group',
        'check_in',
        'deleted_at',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Participant')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    protected $casts = [
        'is_checkout' => 'boolean',
        'is_mdr_customer' => 'boolean',
        'is_free' => 'boolean',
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

    public function userDetailView(): BelongsTo
    {
        return $this->belongsTo(UserDetailView::class, 'user_id', 'user_id');
    }

    public function classes(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id', 'id');
    }

    public function sessionPromotionView(): BelongsTo
    {
        return $this->belongsTo(SessionPromotionView::class, 'session_id', 'session_id');
    }

    public function eventTransaction(): BelongsTo
    {
        return $this->belongsTo(EventTransaction::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }

    public function sessionPromotion(): BelongsTo
    {
        return $this->belongsTo(SessionPromotion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sessionPromotionNewView(): BelongsTo
    {
        return $this->belongsTo(SessionPromotionView::class, 'session_id', 'session_id');
    }

    public function eventVoucher()
    {
        return $this->belongsTo(EventVoucher::class, 'event_voucher_id');
    }
}
