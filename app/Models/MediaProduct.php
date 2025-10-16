<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MediaProduct extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'product_id',
        'image'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('MediaProduct')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
