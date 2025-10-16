<?php

namespace App\Models;

use Carbon\Carbon;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classes extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order',
        'event_id',
        'name',
        'hexa',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Classes')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function getSessionDatesWithLabels()
    {
        $sessions = $this->sessions;

        // Mengambil tanggal unik dari sesi-sesi tersebut
        $dates = $sessions->pluck('date')->unique()->sort()->values()->map(function ($date, $index) {
            $carbonDate = Carbon::parse($date);
            return [
                'value' => $carbonDate->format('Y-m-d'),
                'label' => 'Day ' . ($index + 1),
            ];
        });

        return $dates->pluck('label', 'value');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function participant(): HasOne
    {
        return $this->hasOne(Participant::class);
    }

    public function sessionPromotionView(): HasMany
    {
        return $this->hasMany(SessionPromotionView::class, 'class_id', 'id');
    }
}
