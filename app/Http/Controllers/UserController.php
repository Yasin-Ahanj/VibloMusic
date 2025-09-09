<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\UserTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    use UserTrait;

    public function login(Request $request)
    {
        try {
            $data = $request->all();
            $user = $this->isUserExists($data['telegram_id']) ? $this->getUser($data['telegram_id']) : $this->createUser($data);
            $token = $this->setToken($user);
            return response()->json(['ok' => true, 'token' => $token], 200);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 401);
        }
    }
    
    public function getUserInfo()
    {
        $user = Auth::user();
        return response()->json(['ok' => true, 'user' => $user]);
    }


}
