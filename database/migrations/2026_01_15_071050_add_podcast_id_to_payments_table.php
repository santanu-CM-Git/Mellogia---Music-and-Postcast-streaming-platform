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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('podcast_id')->nullable()->after('subscription_id')->constrained()->onDelete('set null');
            $table->index('podcast_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['podcast_id']);
            $table->dropIndex(['podcast_id']);
            $table->dropColumn('podcast_id');
        });
    }
};
