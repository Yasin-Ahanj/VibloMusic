<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    protected $table = 'musics';

    protected $fillable = [
        'file_id',
        'file_path',
        'file_bot_url',
        'mime_type',
        'duration',
        'title',
        'performer',
        'created_at',
        'updated_at',
        'thumbnail_file_id',
        'thumbnail_file_unique_id',
    ];

}
