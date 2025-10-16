<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrcodeView extends Model
{
    protected $table = 'qrcode_views';

    public $timestamps = false;

    protected $fillable = [
        'event_transaction_uuid',
        'transaction_status',
        'event_name',
        'class_name',
        'session_name',
        'session_time',
        'session_due_time',
        'session_date',
        'participant_code',
        'participant_fullName',
        'participant_email',
        'participant_phone',
    ];
}
