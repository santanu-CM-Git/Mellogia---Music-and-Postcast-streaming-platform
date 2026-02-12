<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Change column type to string first
        Schema::table('songs', function (Blueprint $table) {
            $table->string('duration')->default('00:00:00')->change();
        });

        // Step 2: Convert existing integer values to H:i:s
        $songs = DB::table('songs')->get();
        foreach ($songs as $song) {
            $val = $song->duration;
            // Only convert if it looks like a plain number (not already H:i:s)
            if (is_numeric($val)) {
                $seconds = (int) $val;
                DB::table('songs')->where('id', $song->id)->update([
                    'duration' => gmdate('H:i:s', $seconds)
                ]);
            }
        }
    }

    public function down(): void
    {
        // Convert H:i:s back to seconds
        $songs = DB::table('songs')->get();
        foreach ($songs as $song) {
            $parts = explode(':', $song->duration ?? '00:00:00');
            $seconds = count($parts) === 3
                ? ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2]
                : 0;
            DB::table('songs')->where('id', $song->id)->update(['duration' => $seconds]);
        }

        Schema::table('songs', function (Blueprint $table) {
            $table->integer('duration')->default(0)->change();
        });
    }
};
