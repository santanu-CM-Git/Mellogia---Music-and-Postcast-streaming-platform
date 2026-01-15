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
        Schema::table('podcasts', function (Blueprint $table) {
            // Check if 'category' column exists and drop it
            if (Schema::hasColumn('podcasts', 'category')) {
                $table->dropColumn('category');
            }

            // Add category_id as foreign key if it doesn't exist
            if (!Schema::hasColumn('podcasts', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('description')->constrained('categories')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('podcasts', function (Blueprint $table) {
            // Drop category_id if it exists
            if (Schema::hasColumn('podcasts', 'category_id')) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            }

            // Add back category as string if needed
            if (!Schema::hasColumn('podcasts', 'category')) {
                $table->string('category')->nullable()->after('description');
            }
        });
    }
};
