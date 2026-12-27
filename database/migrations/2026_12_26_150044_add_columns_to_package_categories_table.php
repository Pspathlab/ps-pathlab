<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('package_categories', 'category_name')) {
                $table->string('category_name')->nullable();
            }
            if (!Schema::hasColumn('package_categories', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('package_categories', 'status')) {
                $table->boolean('status')->default(true);
            }
            if (!Schema::hasColumn('package_categories', 'is_public')) {
                $table->boolean('is_public')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('package_categories', function (Blueprint $table) {
            $columns = [];
            foreach (['category_name', 'image', 'status', 'is_public'] as $column) {
                if (Schema::hasColumn('package_categories', $column)) {
                    $columns[] = $column;
                }
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
