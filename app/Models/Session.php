<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Session extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order',
        'classes_id',
        'event_id',
        'name',
        'description',
        'quota',
        'price',
        'time',
        'due_time',
        'date',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Session')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function updateQuota(int $change, ?string $reason = null)
    {
        // Hitung kuota baru
        $newQuota = ($this->quotaHistories()->orderBy('created_at', 'desc')->orderBy('id', 'desc')->first()?->remaining_quota ?? $this->quota) + $change;

        if ($newQuota < 0) {
            throw new \Exception('Quota cannot be negative.');
        }

        // Simpan perubahan ke history
        SessionQuotaHistory::create([
            'session_id' => $this->id,
            'quota_change' => $change,
            'remaining_quota' => $newQuota,
            'reason' => $reason,
        ]);
    }

    public function classes(): BelongsTo
    {
        return $this->belongsTo(Classes::class);
    }

    public function sessionPromotion(): HasOne
    {
        return $this->hasOne(SessionPromotion::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function eventVoucherSessions(): HasMany
    {
        return $this->hasMany(EventVoucherSession::class);
    }

    public function quotaHistories(): HasMany
    {
        return $this->hasMany(SessionQuotaHistory::class);
    }
}
