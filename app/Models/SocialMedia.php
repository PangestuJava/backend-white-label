<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class SocialMedia extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        "name",
        "image",
        "link",
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('SocialMedia')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }
}
