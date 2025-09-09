<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\ArchiveMusic;
use App\Models\Music;
use App\Models\UserFriendship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MusicController extends Controller
{
    public function getMusicList(Request $request, $id)
    {
        $user = Auth::user();
        $data = $request->all();
        $pageNumber = $data['page_number'] ?? 1;
        $pageSize = $data['page_size'] ?? 10;
        //checking is my own archive
        $archive = Archive::where('user_id', $user->id)
            ->where('id', $id)
            ->exists();
        if ($archive) {
            $musics = Archive::join('music_archive', 'music_archive.archive_id', '=', 'archives.id')
                ->join('musics', 'musics.id', '=', 'music_archive.music_id')
                ->where('archives.id', $id)
                ->orderBy('id', 'desc')
                ->paginate($pageSize, ['*'], $pageNumber);
            return response()->json(['ok' => true, 'musics' => $musics]);
        } else {
            $archive = Archive::find($id);

            if ($archive->is_private == 1) {
                Log::error('user tried to access private archive');
                throw new \Exception('user tried to access private archive');
            }

            $friendUserId = $archive->user_id;
            $friendRel = UserFriendship::where('user_id', $user->id)
                ->where('friend_id', $friendUserId)
                ->exists();
            if (!$friendRel) {
                return response()->json(['ok' => false, 'error' => 'user tried to access friend archive list of other user'], 401);
            }
            $musics = Archive::join('music_archive', 'music_archive.archive_id', '=', 'archives.id')
                ->join('musics', 'musics.id', '=', 'music_archive.music_id')
                ->where('archives.id', $id)
                ->orderBy('id', 'desc')
                ->paginate($pageSize, ['*'], $pageNumber);
            return response()->json(['ok' => true, 'musics' => $musics]);
        }

    }

    public function deleteMusic($id)
    {
        try {
            $user = Auth::user();
            $music = Music::find($id);
            Archive::join('music_archive', 'music_archive.archive_id', '=', 'archives.id')
                ->join('musics', 'musics.id', '=', 'music_archive.music_id')
                ->where('archives.user_id', $user->id)
                ->where('musics.id', $id)
                ->first();
            $music->delete();
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function moveMusics(Request $request)
    {
        try {
            $user = Auth::user();
            $data = $request->all();
            $musics = json_decode($data['musics']);
            $archiveId = $data['archive_id'];

            Archive::join('music_archive', 'music_archive.archive_id', '=', 'archives.id')
                ->where('archives.user_id', $user->id)
                ->whereIn('music_archive.music_id', $musics)
                ->update(['archive_id' => $archiveId]);

            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function getMusic($id)
    {
        $user = Auth::user();
        $query = Archive::join('music_archive', 'music_archive.archive_id', '=', 'archives.id')
            ->join('musics', 'musics.id', '=', 'music_archive.music_id')
            ->where('archives.user_id', $user->id)
            ->where('musics.id', $id)
            ->select('musics.*')
            ->first();
        if (!$query) {
            return response()->json(['ok' => false, 'error' => 'music not found'], 404);
        }
        return response()->json(['ok' => true, 'music' => $query]);
    }
}
