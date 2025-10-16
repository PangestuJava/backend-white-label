<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventVoucherSession extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'event_voucher_sessions';

    protected $fillable = [
        'event_id',
        'event_voucher_id',
        'session_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('EventVoucherSession')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function eventVoucher(): BelongsTo
    {
        return $this->belongsTo(EventVoucher::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }
}
