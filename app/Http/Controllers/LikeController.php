<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function count()
    {
        $user = Auth::user();
        $likesCount = Like::where('user_id', $user->id)
            ->count();
        return response()->json(['ok' => true, 'count' => $likesCount]);
    }
}
