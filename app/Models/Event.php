<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    use HasFactory, LogsActivity, HasSlug, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'company_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'country_code',
        'contact',
        'image',
        'name_maps',
        'url_maps',
        'tax',
        'time',
        'due_time',
        'date',
        'due_date',
        'is_internal',
        'country',
        'city',
        'is_domicile',
        'is_mdr_customer',
        'is_active',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Event')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    protected $casts = [
        'is_active' => 'integer',
        'is_domicile' => 'integer',
    ];

    /**
     * Get the options for generating the slug.
     */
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

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(Classes::class);
    }

    public function eventVouchers(): HasMany
    {
        return $this->hasMany(EventVoucher::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function eventTransactions(): HasMany
    {
        return $this->hasMany(EventTransaction::class);
    }

    public function userEvents(): HasMany
    {
        return $this->hasMany(UserEvent::class);
    }

    public function mediaEvents(): HasMany
    {
        return $this->hasMany(MediaEvent::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function eventVoucherSessions(): HasMany
    {
        return $this->hasMany(EventVoucherSession::class);
    }

    public function eventVisits(): HasMany
    {
        return $this->hasMany(EventVisit::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_events', 'event_id', 'user_id')->withTimestamps();
    }
}
