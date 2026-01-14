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
        // Add string columns to songs table for collaborators
        Schema::table('songs', function (Blueprint $table) {
            $table->text('contributors')->nullable()->after('has_collaborator');
            $table->text('song_writers')->nullable()->after('contributors');
            $table->text('musicians')->nullable()->after('song_writers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn(['contributors', 'song_writers', 'musicians']);
        });
    }
};
