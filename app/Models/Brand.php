<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;

class Brand extends Model
{
    use HasFactory, LogsActivity, HasSlug, SoftDeletes;

    protected $fillable = [
        "user_id",
        "uuid",
        "company_id",
        "business_type_id",
        "name",
        "slug",
        "total_employee",
        "contact",
        "pic",
        'pic_country_code',
        "pic_contact",
        "country",
        "province",
        "city",
        "address",
        "postal_code",
        'approval',
        'reason',
        'image',
        'is_active',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Brand')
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

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function businessType(): BelongsTo
    {
        return $this->belongsTo(BusinessType::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }
}
