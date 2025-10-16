<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'event_transaction_id',
        'tour_transaction_id',
        'source_type',
        'type',
        'status',
        'transaction_number',
        'total_price',
        'token',
        'channel',
        'billing_notes',
        'url',
        'response',
        'billing_date',
        'billing_due_date',
        'is_withdraw',
        'paid_at',
    ];

    protected $casts = [
        'response' => 'json',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Transaction')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    // protected static function boot()
    // {
    //     parent::boot();
    //     // Generate UUID before creating a new record
    //     static::creating(function ($model) {
    //         $model->uuid = Uuid::uuid4()->toString();
    //     });
    // }

    public function eventTransaction(): BelongsTo
    {
        return $this->belongsTo(EventTransaction::class);
    }

    public function tourTransaction(): BelongsTo
    {
        return $this->belongsTo(TourTransaction::class, 'tour_transaction_id', 'id');
    }
}
