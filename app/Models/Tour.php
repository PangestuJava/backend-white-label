<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tour extends Model
{
    use HasFactory, LogsActivity, SoftDeletes, HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'company_id',
        'brand_id',
        'merchant',
        'client_key',
        'server_key',
        'slug',
        'name',
        'contact',
        'description',
        'country',
        'city',
        'tax',
        'active_period',
        'available_days',
        'booking_minimum',
        'day_duration',
        'hour_duration',
        'url_maps',
        'detail_meeting_point',
        'is_identity',
        'is_birth_date',
        'is_gender',
        'is_active',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Tour')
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

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function tourTypes()
    {
        return $this->belongsToMany(TourType::class, 'tour_has_types', 'tour_id', 'tour_type_id')
            ->withTimestamps();
    }

    public function cityDestinations()
    {
        return $this->belongsToMany(CityDestination::class, 'tour_has_city_destinations', 'tour_id', 'city_destination_id')
            ->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_tours', 'tour_id', 'user_id')
            ->withTimestamps();
    }

    public function mediaTours(): HasMany
    {
        return $this->hasMany(MediaTour::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function rundowns(): HasMany
    {
        return $this->hasMany(TourHasRundown::class);
    }

    public function ticketTour(): HasMany
    {
        return $this->hasMany(TicketTour::class);
    }

    public function ticketTourHasQuotas(): HasMany
    {
        return $this->hasMany(TicketTourHasQuota::class);
    }

    public function ticketTourPromotions(): HasMany
    {
        return $this->hasMany(TicketTourPromotion::class, 'tour_id');
    }

    public function tourTransaction(): HasOne
    {
        return $this->hasOne(TourTransaction::class);
    }

    public function tourParticipants(): HasMany
    {
        return $this->hasMany(TourParticipant::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
