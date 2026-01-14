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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        \DB::table('site_settings')->insert([
            ['key' => 'subscription_required', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_name', 'value' => 'Mellogia', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_logo', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_email', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_phone', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_address', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'footer_text', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'facebook_url', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'twitter_url', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'instagram_url', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'youtube_url', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
