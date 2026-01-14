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
            $table->text('lyrics')->nullable()->after('cover_image');
            $table->text('details')->nullable()->after('lyrics');
            $table->foreignId('language_id')->nullable()->after('details')->constrained('languages')->onDelete('set null');
            $table->string('category')->nullable()->after('language_id');
            $table->text('copyright_info')->nullable()->after('category');
            $table->date('release_date')->nullable()->after('copyright_info');
            $table->time('release_time')->nullable()->after('release_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->dropForeign(['language_id']);
            $table->dropColumn(['lyrics', 'details', 'language_id', 'category', 'copyright_info', 'release_date', 'release_time']);
        });
    }
};
