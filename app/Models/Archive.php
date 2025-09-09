<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    public $timestamps = false;
    protected $table = 'archives';
    protected $fillable = [
        'name',
        'is_private',
        'icon_name',
        'icon_color',
        'user_id',
    ];
}
