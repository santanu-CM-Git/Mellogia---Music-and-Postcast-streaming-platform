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
        // Step 1: Migrate data from artists to artist_profiles
        // For artists that have a user_id, match with existing artist_profiles or create new ones
        DB::statement("
            INSERT INTO artist_profiles (user_id, artist_name, bio, image, status, created_at, updated_at)
            SELECT 
                a.user_id,
                a.name as artist_name,
                a.bio,
                a.image,
                COALESCE(ap.status, 'approved') as status,
                a.created_at,
                a.updated_at
            FROM artists a
            LEFT JOIN artist_profiles ap ON a.user_id = ap.user_id
            WHERE a.user_id IS NOT NULL
            AND NOT EXISTS (
                SELECT 1 FROM artist_profiles ap2 
                WHERE ap2.user_id = a.user_id
            )
        ");

        // Step 2: Create a mapping table to track old artist_id -> new artist_profile_id
        // We'll use this to update foreign keys
        DB::statement("
            CREATE TEMPORARY TABLE artist_id_mapping AS
            SELECT 
                a.id as old_artist_id,
                ap.id as new_artist_profile_id
            FROM artists a
            INNER JOIN artist_profiles ap ON a.user_id = ap.user_id
            WHERE a.user_id IS NOT NULL
        ");

        // Step 3: Update songs table - change artist_id to point to artist_profiles
        DB::statement("
            UPDATE songs s
            INNER JOIN artist_id_mapping aim ON s.artist_id = aim.old_artist_id
            SET s.artist_id = aim.new_artist_profile_id
        ");

        // Step 4: Update albums table - change artist_id to point to artist_profiles
        DB::statement("
            UPDATE albums a
            INNER JOIN artist_id_mapping aim ON a.artist_id = aim.old_artist_id
            SET a.artist_id = aim.new_artist_profile_id
        ");

        // Step 5: Update artist_user table - change artist_id to point to artist_profiles
        DB::statement("
            UPDATE artist_user au
            INNER JOIN artist_id_mapping aim ON au.artist_id = aim.old_artist_id
            SET au.artist_id = aim.new_artist_profile_id
        ");

        // Step 6: Drop foreign key constraints before dropping the artists table
        Schema::table('songs', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('albums', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        Schema::table('artist_user', function (Blueprint $table) {
            $table->dropForeign(['artist_id']);
        });

        // Step 7: Recreate foreign keys pointing to artist_profiles
        Schema::table('songs', function (Blueprint $table) {
            $table->foreign('artist_id')->references('id')->on('artist_profiles')->onDelete('cascade');
        });

        Schema::table('albums', function (Blueprint $table) {
            $table->foreign('artist_id')->references('id')->on('artist_profiles')->onDelete('cascade');
        });

        Schema::table('artist_user', function (Blueprint $table) {
            $table->foreign('artist_id')->references('id')->on('artist_profiles')->onDelete('cascade');
        });

        // Step 8: Drop the artists table
        Schema::dropIfExists('artists');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: This rollback is complex and may lose data
        // Recreate artists table
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('bio')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        // Migrate data back (this will only work if we have user_id matches)
        DB::statement("
            INSERT INTO artists (user_id, name, bio, image, created_at, updated_at)
            SELECT 
                user_id,
                artist_name as name,
                bio,
                image,
                created_at,
                updated_at
            FROM artist_profiles
            WHERE user_id IS NOT NULL
        ");

        // Note: Foreign key updates back to artists would require additional mapping
        // This is a simplified rollback - full rollback would need to track original IDs
    }
};
