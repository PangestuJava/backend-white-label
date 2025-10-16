<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SessionPromotionView extends Model
{
    // Specify the table name
    protected $table = 'session_promotions_view';

    public function participant(): HasOne
    {
        return $this->hasOne(Participant::class, 'session_id', 'session_id');
    }
}
