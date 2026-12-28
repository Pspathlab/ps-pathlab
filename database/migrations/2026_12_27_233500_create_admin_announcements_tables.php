<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_announcements')) {
            Schema::create('admin_announcements', function (Blueprint $table) {
                $table->id();
                $table->boolean('display_announcement')->default(false);
                $table->string('title');
                $table->text('announcement_message')->nullable();
                $table->string('image')->nullable();
                $table->json('visible_roles')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('admin_announcement_replies')) {
            Schema::create('admin_announcement_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('announcement_id')
                    ->constrained('admin_announcements')
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->text('reply');
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->timestamps();

                $table->index('parent_id');
                $table->foreign('parent_id')
                    ->references('id')
                    ->on('admin_announcement_replies')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_announcement_replies');
        Schema::dropIfExists('admin_announcements');
    }
};
