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
        Schema::table('music_archive', function (Blueprint $table) {
            $table->foreign('music_id')->references('id')->on('musics')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('archive_id')->references('id')->on('archives')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('music_archive', function (Blueprint $table) {
            //
        });
    }
};
