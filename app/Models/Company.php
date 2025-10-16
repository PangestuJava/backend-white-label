<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'company_account_id',
        'fee_event_id',
        'business_type_id',
        'name',
        'slug',
        'pic',
        'pic_country_code',
        'pic_contact',
        'country',
        'province',
        'city',
        'address',
        'postal_code',
        'approval',
        'reason',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'image',
        'bank_book',
        'ktp',
        'nib',
        'business_license',
        'npwp',
        'deed_of_establishment',
        'photo_of_business_premises',
        'coordinate',
        'contract',
        'is_active',
        'is_fee_by_ticket',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_fee_by_ticket' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Company')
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function businessType(): BelongsTo
    {
        return $this->belongsTo(BusinessType::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }

    public function feeEvent(): BelongsTo
    {
        return $this->belongsTo(Fee::class, 'fee_event_id');
    }

    public function companyAccount(): BelongsTo
    {
        return $this->belongsTo(User::class, 'company_account_id');
    }

    public function transactions()
    {
        return $this->hasManyThrough(Transaction::class, Event::class);
    }

    public function withdraws(): HasMany
    {
        return $this->hasMany(Withdraw::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'company_id');
    }
}
