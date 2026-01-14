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
        Schema::table('albums', function (Blueprint $table) {
            $table->boolean('is_public')->default(false)->after('release_date');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_public');
            $table->string('artist')->nullable()->after('approval_status');
            $table->text('copyright_info')->nullable()->after('artist');
            $table->time('release_time')->nullable()->after('copyright_info');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('albums', function (Blueprint $table) {
            $table->dropColumn(['is_public', 'approval_status', 'artist', 'copyright_info', 'release_time']);
        });
    }
};
