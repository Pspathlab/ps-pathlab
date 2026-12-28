<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('specialty_categories')) {
            Schema::create('specialty_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('icon')->nullable();
                $table->unsignedInteger('order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('specialties')) {
            Schema::create('specialties', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->foreignId('specialty_category_id')
                    ->constrained('specialty_categories')
                    ->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['name', 'specialty_category_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specialties');
        Schema::dropIfExists('specialty_categories');
    }
};
