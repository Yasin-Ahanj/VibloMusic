<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('musics', function (Blueprint $table) {
            $table->dropColumn('forwarded_message_id');
            $table->dropColumn('telegram_message_id');
            $table->dropColumn('original_file_name');
            $table->dropColumn('telegram_username');
            $table->dropColumn('telegram_user_id');

            $table->renameColumn('file_url', 'file_bot_url');
            $table->longText('file_channel_url');
            $table->longText('thumbnail_file_id');
            $table->longText('thumbnail_file_unique_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('musics', function (Blueprint $table) {
            //
        });
    }
};
