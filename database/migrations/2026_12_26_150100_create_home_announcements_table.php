<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('home_announcements')) {
            Schema::create('home_announcements', function (Blueprint $table) {
                $table->id();
                $table->boolean('display_popup')->default(false);
                $table->string('title')->nullable();
                $table->string('button_name')->nullable();
                $table->boolean('display_image')->default(false);
                $table->text('announcement_message')->nullable();
                $table->string('announcement_image')->nullable();
                $table->string('link')->nullable();
                $table->boolean('display_query_form')->default(true);
                $table->json('query_form_fields')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_announcements');
    }
};
