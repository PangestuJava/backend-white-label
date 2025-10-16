<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;

class CityDestination extends Model
{
    use HasFactory, LogsActivity, HasSlug;

    protected $fillable = [
        'uuid',
        'country',
        'name',
        'slug',
        'hexa',
        'description',
        'image',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('CityDestination')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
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
        return $this->belongsToMany(Tour::class, 'tour_has_city_destinations', 'city_destination_id', 'tour_id')
            ->withTimestamps();
    }
}
