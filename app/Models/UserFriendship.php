<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFriendship extends Model
{
    protected $table = 'user_friendship';

    protected $fillable = [
        'user_id',
        'friend_id',
    ];
}
