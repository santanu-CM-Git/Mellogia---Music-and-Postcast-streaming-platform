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
        Schema::table('podcasts', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('description')->constrained('categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('podcasts', function (Blueprint $table) {
            // Check if category_id exists before trying to drop it
            if (Schema::hasColumn('podcasts', 'category_id')) {
                // Try to drop foreign key if it exists
                try {
                    $table->dropForeign(['category_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
                $table->dropColumn('category_id');
            }
            // Also check for old 'category' column
            if (Schema::hasColumn('podcasts', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};
