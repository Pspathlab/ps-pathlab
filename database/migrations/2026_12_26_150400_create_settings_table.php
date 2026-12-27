<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('site_name')->nullable();
                $table->string('search_distance')->nullable();
                $table->string('primary_phone')->nullable();
                $table->string('alt_phone')->nullable();
                $table->string('website_email')->nullable();
                $table->string('booking_form_email')->nullable();
                $table->string('contact_form_email')->nullable();
                $table->text('business_address')->nullable();
                $table->text('copyright')->nullable();
                $table->text('footer_about')->nullable();

                $table->string('facebook_url')->nullable();
                $table->string('twitter_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('instagram_url')->nullable();
                $table->string('youtube_url')->nullable();
                $table->string('google_plus_url')->nullable();
                $table->string('pinterest_url')->nullable();

                $table->string('meta_title')->nullable();
                $table->text('meta_keyword')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('extra_meta')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
