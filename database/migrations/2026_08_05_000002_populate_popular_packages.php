<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Set popular = 1 for existing packages that should appear in the sidebar
        DB::table('packages')->where('is_public', 1)->update(['popular' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the change
        DB::table('packages')->where('is_public', 1)->update(['popular' => 0]);
    }
};
