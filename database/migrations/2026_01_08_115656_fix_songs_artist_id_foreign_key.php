<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the old foreign key constraint that references artists table
        Schema::table('songs', function (Blueprint $table) {
            // Try to drop the foreign key if it exists
            $table->dropForeign(['artist_id']);
        });

        // Recreate the foreign key to point to artist_profiles
        Schema::table('songs', function (Blueprint $table) {
            $table->foreign('artist_id')
                  ->references('id')
                  ->on('artist_profiles')
                  ->onDelete('cascade');
        });

        // Do the same for albums table
        Schema::table('albums', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('albums', function (Blueprint $table) {
            $table->foreign('artist_id')
                  ->references('id')
                  ->on('artist_profiles')
                  ->onDelete('cascade');
        });

        // Do the same for artist_user table
        Schema::table('artist_user', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('artist_user', function (Blueprint $table) {
            $table->foreign('artist_id')
                  ->references('id')
                  ->on('artist_profiles')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: We can't easily reverse this without the artists table
        // This migration assumes artists table has been dropped
        Schema::table('songs', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('albums', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('artist_user', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });
    }
};
