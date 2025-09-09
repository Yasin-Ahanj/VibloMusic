<?php

namespace App\Traits;

use App\Enums\ArchiveEnum;
use App\Models\Archive;
use App\Models\Music;

trait ArchiveTrait
{
    public function insertAllMusicArchive($userId)
    {
        return Archive::create([
            'name' => ArchiveEnum::ALL_MUSICS->value,
            'user_id' => $userId,
            'is_private' => false,
            'icon_name' => 'Folder',
            'icon_color' => '#d9e3f0',
        ]);
    }


    public function isAllMuisicArchiveExists($userId)
    {
        return Archive::where('user_id', $userId)
            ->where('name', ArchiveEnum::ALL_MUSICS->value)
            ->exists();
    }

    public function getAllMusicArchive($userId)
    {
        return Archive::where('user_id', $userId)
            ->where('name', ArchiveEnum::ALL_MUSICS->value)
            ->first();
    }
}
