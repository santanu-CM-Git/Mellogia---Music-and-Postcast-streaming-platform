<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Note: The artists table is not actually used in the application.
     * This migration just removes the unused table and fixes any foreign key constraints.
     */
    public function up(): void
    {
        // Drop foreign key from song_featured_artists if it exists and references artists table
        if (Schema::hasTable('song_featured_artists')) {
            // Find and drop any foreign key constraints that reference the artists table
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'song_featured_artists'
                AND COLUMN_NAME = 'artist_id'
                AND REFERENCED_TABLE_NAME = 'artists'
            ");

            // Drop each foreign key found
            foreach ($foreignKeys as $fk) {
                $constraintName = is_object($fk) ? $fk->CONSTRAINT_NAME : $fk['CONSTRAINT_NAME'];
                DB::statement("ALTER TABLE song_featured_artists DROP FOREIGN KEY `{$constraintName}`");
            }
        }

        // Drop the unused artists table
        Schema::dropIfExists('artists');
    }

    /**
     * Reverse the migrations.
     * Note: Since artists table was not used, we just recreate an empty table structure.
     */
    public function down(): void
    {
        // Recreate the artists table (empty, since it wasn't used)
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('bio')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        // Recreate foreign key for song_featured_artists if it exists
        if (Schema::hasTable('song_featured_artists')) {
            try {
                Schema::table('song_featured_artists', function (Blueprint $table) {
                    $table->foreign('artist_id')->references('id')->on('artists')->onDelete('cascade');
                });
            } catch (\Exception $e) {
                // Ignore if foreign key creation fails
            }
        }
    }
};
