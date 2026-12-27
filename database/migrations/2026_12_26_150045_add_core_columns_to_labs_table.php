<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('labs', function (Blueprint $table) {
            if (!Schema::hasColumn('labs', 'url')) {
                $table->string('url')->nullable()->unique();
            }
            if (!Schema::hasColumn('labs', 'website_link')) {
                $table->string('website_link')->nullable();
            }
            if (!Schema::hasColumn('labs', 'office_email')) {
                $table->string('office_email')->nullable();
            }
            if (!Schema::hasColumn('labs', 'office_phone')) {
                $table->string('office_phone')->nullable();
            }
            if (!Schema::hasColumn('labs', 'contact_person')) {
                $table->string('contact_person')->nullable();
            }
            if (!Schema::hasColumn('labs', 'contact_person_number')) {
                $table->string('contact_person_number')->nullable();
            }
            if (!Schema::hasColumn('labs', 'cc_emails')) {
                $table->text('cc_emails')->nullable();
            }
            if (!Schema::hasColumn('labs', 'bcc_emails')) {
                $table->text('bcc_emails')->nullable();
            }
            if (!Schema::hasColumn('labs', 'ambulance_service')) {
                $table->boolean('ambulance_service')->default(false);
            }
            if (!Schema::hasColumn('labs', 'state')) {
                $table->string('state')->nullable();
            }
            if (!Schema::hasColumn('labs', 'city')) {
                $table->text('city')->nullable();
            }
            if (!Schema::hasColumn('labs', 'pincode')) {
                $table->string('pincode')->nullable();
            }
            if (!Schema::hasColumn('labs', 'address')) {
                $table->text('address')->nullable();
            }
            if (!Schema::hasColumn('labs', 'lab_services')) {
                $table->text('lab_services')->nullable();
            }
            if (!Schema::hasColumn('labs', 'status')) {
                $table->boolean('status')->default(true);
            }
            if (!Schema::hasColumn('labs', 'booking_status')) {
                $table->boolean('booking_status')->default(true);
            }
            if (!Schema::hasColumn('labs', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('labs', 'logo')) {
                $table->string('logo')->nullable();
            }
            if (!Schema::hasColumn('labs', 'lab_certificate')) {
                $table->string('lab_certificate')->nullable();
            }
            if (!Schema::hasColumn('labs', 'lab_photo')) {
                $table->string('lab_photo')->nullable();
            }
            if (!Schema::hasColumn('labs', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable();
            }
            if (!Schema::hasColumn('labs', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('labs', function (Blueprint $table) {
            $columns = [
                'url', 'website_link', 'office_email', 'office_phone',
                'contact_person', 'contact_person_number', 'cc_emails', 'bcc_emails',
                'ambulance_service', 'state', 'city', 'pincode', 'address',
                'lab_services', 'status', 'booking_status', 'description',
                'logo', 'lab_certificate', 'lab_photo', 'created_by', 'updated_by',
            ];

            $existing = array_values(array_filter(
                $columns,
                fn (string $column) => Schema::hasColumn('labs', $column)
            ));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
