<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionPromotion extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'session_id',
        'type',
        'value',
        'after_promo',
        'quota',
        'date',
        'due_date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('SessionPromotion')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function recalculateAfterPromo($newPrice)
    {
        if ($this->type === 'percent') {
            $afterPromo = $newPrice - ($newPrice * ($this->value / 100));
        } else {
            $afterPromo = $newPrice - $this->value;
        }

        // Ensure afterPromo is not negative
        $this->after_promo = max($afterPromo, 0);
        $this->save();
    }
}
