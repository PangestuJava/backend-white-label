<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, LogsActivity, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'email',
        'username',
        'is_admin',
        'is_company',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('User')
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

    public function userDetail(): HasOne
    {
        return $this->hasOne(UserDetail::class);
    }

    public function userPasswords(): HasMany
    {
        return $this->hasMany(UserPassword::class);
    }

    public function getLatestPassword()
    {
        return $this->userPasswords()->get()->last()->password;
    }

    //override method in Laravel's default Authenticatable traits (to achieve authentication with separate password table)
    public function getAuthPassword()
    {
        return $this->getLatestPassword();
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class);
    }

    public function reportRatings(): HasMany
    {
        return $this->hasMany(ReportRating::class);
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
        return $this->hasMany(Event::class, 'user_events', 'user_id', 'event_id')->withTimestamps();
    }

    public function tours()
    {
        return $this->belongsToMany(Tour::class, 'user_tours', 'user_id', 'tour_id')
            ->withTimestamps();
    }

    public function companyAccount(): HasOne
    {
        return $this->hasOne(Company::class, 'company_account_id');
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'user_events', 'user_id', 'event_id')->withTimestamps();
    }
}
