<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sliders')) {
            Schema::create('sliders', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('image');
                $table->string('image_link')->nullable();
                $table->boolean('show_query_form')->default(false);
                $table->string('page');
                $table->boolean('status')->default(true);
                $table->boolean('form_name')->default(false);
                $table->boolean('form_email')->default(false);
                $table->boolean('form_phone')->default(false);
                $table->boolean('form_message')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
