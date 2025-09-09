<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Models\UserMusic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MusicLogController extends Controller
{
    public function getLastFiveMusic()
    {
        $user = Auth::user();
        $musics = UserMusic::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return response()->json(['ok' => true, 'musics' => $musics]);
    }

}
