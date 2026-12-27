<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            if (!Schema::hasColumn('tests', 'status')) {
                $table->boolean('status')->default(true);
            }
            if (!Schema::hasColumn('tests', 'show_to_public')) {
                $table->boolean('show_to_public')->default(true);
            }
            if (!Schema::hasColumn('tests', 'popular')) {
                $table->boolean('popular')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('tests', 'status')) {
                $columns[] = 'status';
            }
            if (Schema::hasColumn('tests', 'show_to_public')) {
                $columns[] = 'show_to_public';
            }
            if (Schema::hasColumn('tests', 'popular')) {
                $columns[] = 'popular';
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
