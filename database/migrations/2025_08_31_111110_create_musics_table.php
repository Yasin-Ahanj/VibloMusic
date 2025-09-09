<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('musics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telegram_user_id')->nullable();
            $table->string('telegram_username')->nullable();
            $table->string('file_id');
            $table->string('file_path')->nullable(); // Telegram file_path from getFile result
            $table->text('file_url')->nullable();   // final https://api.telegram.org/file/bot... URL
            $table->string('original_file_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->integer('duration')->nullable();
            $table->string('title')->nullable();
            $table->string('performer')->nullable();
            $table->bigInteger('telegram_message_id')->nullable(); // message id in user's chat
            $table->bigInteger('forwarded_message_id')->nullable(); // message id in channel after forward
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('musics');
    }
};
