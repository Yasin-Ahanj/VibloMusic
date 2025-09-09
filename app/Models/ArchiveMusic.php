<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveMusic extends Model
{
    public $timestamps = false;
    protected $table = 'music_archive';
    protected $fillable = [
        'music_id',
        'archive_id',
    ];
}
