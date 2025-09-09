<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\UserFriendship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ArchiveController extends Controller
{
    public function count()
    {
        $user = Auth::user();
        $archivesCount = Archive::where('user_id', $user->id)
            ->count();
        return response()->json(['ok' => true, 'count' => $archivesCount]);
    }

    public function list()
    {
        $user = Auth::user();
        $archives = Archive::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();
        return response()->json(['ok' => true, 'archives' => $archives]);
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $data = $request->all();
            Archive::create([
                'name' => $data['name'],
                'is_private' => $data['is_private'],
                'icon_name' => $data['icon_name'],
                'icon_color' => $data['icon_color'],
                'user_id' => $user->id,
            ]);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->all();
            $user = Auth::user();
            $archive = Archive::find($id);
            $archive->user_id == $user->id ? $archive->update($data) : throw new \Exception('user tried to update archive of other user');
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        try {
            $user = Auth::user();
            $archive = Archive::find($id);
            $archive->user_id == $user->id ? $archive->delete() : throw new \Exception('user tried to delete archive of other user');
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function accessFriendsAchiveList($id)
    {
        $user = Auth::user();
        $friendRel = UserFriendship::find($id);
        $friendId = $friendRel->user_id == $user->id ? $friendRel->friend_id : throw new \Exception('user tried to access friend archive list of other user');
        $archive = Archive::where('user_id', $friendId)
            ->where('is_private', 0)
            ->get();
        return response()->json(['ok' => true, 'archives' => $archive]);
    }

    public function getListOfFriendsArchive($id)
    {
        $user = Auth::user();
        $friendRel = UserFriendship::find($id);
        $friendId = $friendRel->user_id == $user->id ? $friendRel->friend_id : throw new \Exception('user tried to access friend archive list of other user');
        $archive = Archive::where('user_id', $friendId)
            ->where('is_private', 0)
            ->get();
        return response()->json(['ok' => true, 'archives' => $archive]);
    }


}
