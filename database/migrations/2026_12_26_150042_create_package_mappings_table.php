<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('package_mappings')) {
            Schema::create('package_mappings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
                $table->foreignId('lab_id')->nullable()->constrained('labs')->nullOnDelete();
                $table->decimal('b2b_price', 10, 2)->nullable();
                $table->string('test_performing_location')->nullable();
                $table->string('test_performing_lab_name')->nullable();
                $table->string('other_lab_name')->nullable();
                $table->string('service_type')->nullable();
                $table->boolean('status')->default(true);
                $table->boolean('is_public')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('package_mappings');
    }
};
