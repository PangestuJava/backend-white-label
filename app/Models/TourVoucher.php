<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourVoucher extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'tour_id',
        'name',
        'type',
        'code',
        'value',
        'quota',
        'date',
        'due_date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TourVoucher')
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

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourVoucherTickets(): HasMany
    {
        return $this->hasMany(TourVoucherTicket::class);
    }

    public function tourTransactions(): HasMany
    {
        return $this->hasMany(TourTransaction::class);
    }
}
