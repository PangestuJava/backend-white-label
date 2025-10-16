<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourType extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'uuid',
        'name',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TourType')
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

    public function tours()
    {
        return $this->belongsToMany(Tour::class, 'tour_has_types', 'tour_type_id', 'tour_id')
            ->withTimestamps();
    }
}
