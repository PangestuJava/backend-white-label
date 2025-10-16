<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserDetailView extends Model
{
    protected $table = 'user_with_detail';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'email',
        'username',
        'is_admin',
        'name',
        'phone',
        'gender',
        'birth_date',
        'country',
        'city',
        'profile_image',
        'password',
    ];

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'user_id', 'user_id');
    }
}