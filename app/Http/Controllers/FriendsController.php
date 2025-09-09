<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserFriendship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FriendsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $friends = UserFriendship::where('user_id', $user->id)->get();

        return response()->json(['ok' => true, 'friends' => $friends]);
    }

    public function addFried(Request $request)
    {
        try {
            $user = Auth::user();
            $data = $request->all();
            $friend = User::where('telegram_id', $data['telegram_id'])->first();
            UserFriendship::create([
                'user_id' => $user->id,
                'friend_id' => $friend->id,
            ]);
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }

    public function removeFried(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $userFriendship = UserFriendship::find($id);
            $user->id == $userFriendship->user_id ? $userFriendship->delete() : throw new \Exception('user tried to delete friend of other user');
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }
    }
}
