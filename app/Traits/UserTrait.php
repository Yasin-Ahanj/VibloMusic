<?php

namespace App\Traits;

use App\Models\User;

trait UserTrait
{
    public function isUserExists($telegramUserId)
    {
        return User::where('telegram_id', $telegramUserId)->exists();
    }

    public function createUser($data)
    {
        return User::create([
            'telegram_id' => $data['telegram_id'],
            'l_name' => $data['l_name'],
            'f_name' => $data['f_name'],
            'is_vip' => $data['is_vip'],
            'prof_pic_file_id' => $data['prof_pic_file_id'],
            'prof_pic_unique_file_id' => $data['prof_pic_unique_file_id'],
        ]);
    }

    public function updateUser($data)
    {
        User::where('telegram_id', $data['telegram_id'])->update([
            'l_name' => $data['l_name'],
            'f_name' => $data['f_name'],
            'is_vip' => $data['is_vip'],
            'prof_pic_file_id' => $data['prof_pic_file_id'],
            'prof_pic_unique_file_id' => $data['prof_pic_unique_file_id'],
        ]);

        return $this->getUser($data['telegram_id']);
    }

    public function getUser($telegramUserId)
    {
        return User::where('telegram_id', $telegramUserId)->first();
    }

    public function setToken($user)
    {
        return $user->createToken('Auth_Telegram')->plainTextToken;
    }
}
