<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Traits\ArchiveTrait;
use App\Traits\MusicTrait;
use App\Traits\UserTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    use UserTrait, ArchiveTrait, MusicTrait;

    public function webhook(Request $request)
    {
        try {
            $update = Telegram::getWebhookUpdates();
            if ($message = $update->getMessage()) {

                //check users data
                $chatId = $message->getChat()->getId();
                $userTelegramId = $message->getFrom()->getId();
                $isPremium = $message->getFrom()->isPremium();


                $lastPhotoOfUser = Telegram::getUserProfilePhotos([
                    'user_id' => $userTelegramId,
                    'limit' => 1
                ]);

                $profPicFileId = count($lastPhotoOfUser['photos']) > 0 ? $lastPhotoOfUser['photos'][0][0]['file_id'] : null;
                $uniqueProfPicFileId = count($lastPhotoOfUser['photos']) > 0 ? $lastPhotoOfUser['photos'][0][0]['file_unique_id'] : null;

                $data = [
                    'telegram_id' => $userTelegramId,
                    'f_name' => $message->getFrom()->getFirstName(),
                    'l_name' => $message->getFrom()->getLastName(),
                    'is_vip' => $isPremium,
                    'prof_pic_file_id' => $profPicFileId,
                    'prof_pic_unique_file_id' => $uniqueProfPicFileId,
                ];
                $user = $this->isUserExists($userTelegramId) ? $this->updateUser($data) : $this->createUser($data);


                if ($message->getAudio()) {

                    //make archive part
                    $allMusicArchive = $this->isAllMuisicArchiveExists($user->id) ? $this->getAllMusicArchive($user->id) : $this->insertAllMusicArchive($user->id);


                    //add music to archive
                    $audio = $message->getAudio();
                    $fileId = $audio->getFileId();

                    $file = Telegram::getFile(['file_id' => $fileId]);


                    Telegram::forwardMessage([
                        'chat_id' => env("TELEGRAM_CHANNEL_ID"),
                        'from_chat_id' => $chatId,
                        'message_id' => $message->getMessageId()
                    ]);


                    $fileUrl = 'https://api.telegram.org/file/bot' . env('TELEGRAM_BOT_TOKEN') . '/' . $file->getFilePath();

                    $musicData = [
                        'duration' => $audio->getDuration(),
                        'file_id' => $fileId,
                        'file_path' => $file->getFilePath(),
                        'file_bot_url' => $fileUrl,
                        'mime_type' => $audio['mime_type'] ?? null,
                        'title' => $audio['title'] ?? null,
                        'performer' => $audio['performer'] ?? null,
                        'thumbnail_file_id' => $audio->getThumbnail()?->getFileId(),
                        'thumbnail_file_unique_id' => $audio->getThumbnail()?->getFileUniqueId(),
                    ];

                    $music = $this->isMusicExisted($fileId) ? $this->getMusic($fileId) : $this->insertMusic($musicData);

                    $this->addMusicToArchive($music->id, $allMusicArchive->id);

                }
            }

            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::error($e);
            return response()->json(['ok' => false, 'error' => $e->getMessage()]);
        }

    }
}
