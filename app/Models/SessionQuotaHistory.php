<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionQuotaHistory extends Model
{
    use HasFactory;

    protected $fillable = ['session_id', 'quota_change', 'remaining_quota', 'reason'];
}
