<?php

namespace App\Traits;

use App\Enums\ArchiveEnum;
use App\Models\Archive;
use App\Models\ArchiveMusic;
use App\Models\Music;

trait MusicTrait
{
    public function insertMusic($data)
    {
        return Music::create([
            'file_id' => $data['file_id'],
            'file_path' => $data['file_path'],
            'file_bot_url' => $data['file_bot_url'],
            'mime_type' => $data['mime_type'],
            'duration' => $data['duration'],
            'title' => $data['title'],
            'performer' => $data['performer'],
            'created_at' => $data['created_at'] ?? now(),
            'updated_at' => $data['updated_at'] ?? now(),
            'thumbnail_file_id' => $data['thumbnail_file_id'],
            'thumbnail_file_unique_id' => $data['thumbnail_file_unique_id'],
        ]);
    }

    public function isMusicExisted($fileId)
    {
        return Music::where('file_id', $fileId)
            ->exists();
    }

    public function getMusic($fileId)
    {
        return Music::where('file_id', $fileId)
            ->first();
    }

    public function addMusicToArchive($musicId, $archiveId)
    {
        return $this->isMusicInAllArchive($musicId, $archiveId) ? $this->getMusicInAllArchive($musicId, $archiveId) : $this->matchMusicToArchive($musicId, $archiveId);
    }

    public function isMusicInAllArchive($musicId, $userId)
    {
        $query = Archive::join('music_archive', 'archives.id', '=', 'music_archive.archive_id')
            ->where('archives.user_id', $userId)
            ->where('archives.name', ArchiveEnum::ALL_MUSICS->value)
            ->where('music_archive.music_id', $musicId)
            ->exists();

        return $query;
    }

    public function getMusicInAllArchive($musicId, $userId)
    {
        return Archive::join('music_archive', 'archives.id', '=', 'music_archive.archive_id')
            ->where('archives.user_id', $userId)
            ->where('archives.name', ArchiveEnum::ALL_MUSICS->value)
            ->where('music_archive.music_id', $musicId)
            ->first();
    }

    public function matchMusicToArchive($musicId, $archiveId)
    {
        return ArchiveMusic::create([
            'music_id' => $musicId,
            'archive_id' => $archiveId,
        ]);
    }
}
