<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lab_test_mappings')) {
            Schema::create('lab_test_mappings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lab_id')->nullable()->constrained('labs')->nullOnDelete();
                $table->foreignId('test_id')->nullable()->constrained('tests')->nullOnDelete();
                $table->string('test_type')->nullable();
                $table->string('department')->nullable();
                $table->string('sub_department')->nullable();
                $table->string('test_code')->nullable();
                $table->string('sample_type')->nullable();
                $table->decimal('mrp_price', 10, 2)->nullable();
                $table->decimal('b2b_price', 10, 2)->nullable();
                $table->decimal('offer_price', 10, 2)->nullable();
                $table->string('tat')->nullable();
                $table->string('method')->nullable();
                $table->text('sample_collection_instructions')->nullable();
                $table->string('volume')->nullable();
                $table->string('time_of_collection')->nullable();
                $table->string('reporting_time')->nullable();
                $table->text('test_preparation')->nullable();
                $table->text('special_instructions')->nullable();
                $table->string('container_name')->nullable();
                $table->string('sample_stability')->nullable();
                $table->boolean('nabl')->default(false);
                $table->boolean('nabh')->default(false);
                $table->string('applicable_gender')->nullable();
                $table->string('age_group')->nullable();
                $table->string('service_type')->nullable();
                $table->string('performing_location')->nullable();
                $table->string('external_lab_name')->nullable();
                $table->boolean('is_public')->default(true);
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_test_mappings');
    }
};
