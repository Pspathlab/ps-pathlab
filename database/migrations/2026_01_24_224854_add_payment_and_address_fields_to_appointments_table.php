<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('discount', 10, 2)->nullable()->after('total_price');
            $table->string('order_id')->nullable()->after('discount');
            $table->string('receipt_number')->nullable()->after('order_id');
            $table->string('transaction_id')->nullable()->after('receipt_number');
            $table->text('patient_address')->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'discount',
                'order_id',
                'receipt_number',
                'transaction_id',
                'patient_address',
            ]);
        });
    }
};
