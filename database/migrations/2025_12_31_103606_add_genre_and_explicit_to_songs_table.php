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
        Schema::table('songs', function (Blueprint $table) {
            $table->foreignId('genre_id')->nullable()->after('category')->constrained('genres')->onDelete('set null');
            $table->boolean('is_explicit')->default(false)->after('genre_id');
            $table->boolean('has_collaborator')->default(false)->after('is_explicit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->dropForeign(['genre_id']);
            if (Schema::hasColumn('songs', 'has_collaborator')) {
                $table->dropColumn('has_collaborator');
            }
            $table->dropColumn(['genre_id', 'is_explicit']);
        });
    }
};
