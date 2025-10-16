<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BusinessType extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        "name",
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('BusinessType')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }

    public function brand(): HasOne
    {
        return $this->hasOne(Brand::class);
    }

    public function unit(): HasOne
    {
        return $this->hasOne(Unit::class);
    }
}
