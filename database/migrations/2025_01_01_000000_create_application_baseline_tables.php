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

        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
                $table->string('name');
                $table->string('url')->nullable();
                $table->boolean('status')->default(true);
                $table->string('code')->nullable();
                $table->text('about')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cities')) {
            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('state_id')->nullable()->constrained('states')->nullOnDelete();
                $table->string('name');
                $table->string('url')->nullable();
                $table->text('about_city')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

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

        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        if (!Schema::hasTable('home_announcements')) {
            Schema::create('home_announcements', function (Blueprint $table) {
                $table->id();
                $table->boolean('display_popup')->default(false);
                $table->string('title')->nullable();
                $table->string('button_name')->nullable();
                $table->boolean('display_image')->default(false);
                $table->text('announcement_message')->nullable();
                $table->string('announcement_image')->nullable();
                $table->string('link')->nullable();
                $table->boolean('display_query_form')->default(true);
                $table->json('query_form_fields')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('branding_settings')) {
            Schema::create('branding_settings', function (Blueprint $table) {
                $table->id();
                $table->string('site_logo')->nullable();
                $table->json('slider_images')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('category')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('site_name')->nullable();
                $table->string('search_distance')->nullable();
                $table->string('primary_phone')->nullable();
                $table->string('alt_phone')->nullable();
                $table->string('website_email')->nullable();
                $table->string('booking_form_email')->nullable();
                $table->string('contact_form_email')->nullable();
                $table->text('business_address')->nullable();
                $table->text('copyright')->nullable();
                $table->text('footer_about')->nullable();

                $table->string('facebook_url')->nullable();
                $table->string('twitter_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('instagram_url')->nullable();
                $table->string('youtube_url')->nullable();
                $table->string('google_plus_url')->nullable();
                $table->string('pinterest_url')->nullable();

                $table->string('meta_title')->nullable();
                $table->text('meta_keyword')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('extra_meta')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('patients')) {
            Schema::create('patients', function (Blueprint $table) {
                $table->id();
                $table->string('uhid')->nullable();
                $table->string('title')->nullable();
                $table->string('first_name');
                $table->string('middle_name')->nullable();
                $table->string('last_name')->nullable();
                $table->date('dob')->nullable();
                $table->unsignedInteger('age')->nullable();
                $table->string('gender')->nullable();
                $table->string('mobile')->nullable();
                $table->string('otp')->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->string('alternate_mobile')->nullable();
                $table->string('email')->nullable();
                $table->string('country')->nullable();
                $table->string('state')->nullable();
                $table->string('city')->nullable();
                $table->string('pin_code')->nullable();
                $table->text('full_address')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sub_departments')) {
            Schema::create('sub_departments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tests')) {
            Schema::create('tests', function (Blueprint $table) {
                $table->id();
                $table->string('test_type')->nullable();
                $table->string('test_name');
                $table->string('test_code')->nullable();
                $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('sub_department_id')->nullable()->constrained('sub_departments')->nullOnDelete();
                $table->string('sample_type')->nullable();
                $table->text('sample_collection_instructions')->nullable();
                $table->text('test_description')->nullable();
                $table->json('multiple_test_names')->nullable();
                $table->json('including_parameter')->nullable();
                $table->boolean('status')->default(true);
                $table->boolean('show_to_public')->default(true);
                $table->boolean('popular')->default(false);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('patient_documents')) {
            Schema::create('patient_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
                $table->string('name')->nullable();
                $table->string('file_path');
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
                $table->string('appointment_type')->nullable();
                $table->string('location')->nullable();
                $table->unsignedBigInteger('lab_id')->nullable();
                $table->date('preferred_date')->nullable();
                $table->time('preferred_time')->nullable();
                $table->boolean('home_sample_collection')->default(false);
                $table->text('special_instructions')->nullable();
                $table->decimal('total_price', 10, 2)->nullable();
                $table->string('payment_method')->nullable();
                $table->string('payment_status')->nullable();
                $table->string('appointment_status')->nullable();
                $table->text('payment_link')->nullable();
                $table->timestamp('payment_link_expires_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('package_categories')) {
            Schema::create('package_categories', function (Blueprint $table) {
                $table->id();
                $table->string('category_name');
                $table->string('image')->nullable();
                $table->boolean('status')->default(true);
                $table->boolean('is_public')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('packages')) {
            Schema::create('packages', function (Blueprint $table) {
                $table->id();
                $table->string('package_name');
                $table->string('package_code')->nullable();
                $table->text('description')->nullable();
                $table->json('category_ids')->nullable();
                $table->json('test_ids')->nullable();
                $table->unsignedInteger('total_parameter')->nullable();
                $table->string('image')->nullable();
                $table->text('preparation')->nullable();
                $table->json('sample_types')->nullable();
                $table->decimal('mrp_price', 10, 2)->nullable();
                $table->decimal('offer_price', 10, 2)->nullable();
                $table->string('reporting_time')->nullable();
                $table->boolean('status')->default(true);
                $table->boolean('is_public')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->date('posting_date')->nullable();
                $table->string('title');
                $table->string('slug')->nullable()->unique();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('labs')) {
            Schema::create('labs', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('url')->nullable()->unique();
                $table->string('website_link')->nullable();
                $table->string('office_email')->nullable();
                $table->string('office_phone')->nullable();
                $table->string('contact_person')->nullable();
                $table->string('contact_person_number')->nullable();
                $table->text('cc_emails')->nullable();
                $table->text('bcc_emails')->nullable();
                $table->boolean('ambulance_service')->default(false);
                $table->string('state')->nullable();
                $table->text('city')->nullable();
                $table->string('pincode')->nullable();
                $table->text('address')->nullable();
                $table->text('lab_services')->nullable();
                $table->boolean('status')->default(true);
                $table->boolean('booking_status')->default(true);
                $table->text('description')->nullable();
                $table->string('logo')->nullable();
                $table->string('lab_certificate')->nullable();
                $table->string('lab_photo')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedBigInteger('lab_center_id')->nullable();
                $table->string('order_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('booking_tests')) {
            Schema::create('booking_tests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->foreignId('test_id')->nullable()->constrained()->nullOnDelete();
                $table->string('test_status')->nullable();
                $table->string('barcode')->nullable();
                $table->string('priority')->nullable();
                $table->unsignedBigInteger('first_printed_by')->nullable();
                $table->timestamp('first_printed_at')->nullable();
                $table->boolean('remove_header_footer')->default(false);
                $table->string('sample_status')->nullable();
                $table->string('report_file')->nullable();
                $table->unsignedBigInteger('report_uploaded_by')->nullable();
                $table->timestamp('report_uploaded_at')->nullable();
                $table->unsignedBigInteger('report_approved_by')->nullable();
                $table->timestamp('report_approved_at')->nullable();
                $table->string('report_status')->nullable();
                $table->text('remark')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('booking_test_items')) {
            Schema::create('booking_test_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_test_id')->constrained()->cascadeOnDelete();
                $table->foreignId('test_id')->nullable()->constrained()->nullOnDelete();
                $table->string('test_status')->nullable();
                $table->string('barcode')->nullable();
                $table->string('priority')->nullable();
                $table->unsignedBigInteger('first_printed_by')->nullable();
                $table->timestamp('first_printed_at')->nullable();
                $table->boolean('remove_header_footer')->default(false);
                $table->string('sample_status')->nullable();
                $table->string('report_file')->nullable();
                $table->unsignedBigInteger('report_uploaded_by')->nullable();
                $table->timestamp('report_uploaded_at')->nullable();
                $table->unsignedBigInteger('report_approved_by')->nullable();
                $table->timestamp('report_approved_at')->nullable();
                $table->string('report_status')->nullable();
                $table->text('remark')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('package_mappings');
        Schema::dropIfExists('states');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('lab_test_mappings');
        Schema::dropIfExists('sliders');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('home_announcements');
        Schema::dropIfExists('branding_settings');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('booking_test_items');
        Schema::dropIfExists('booking_tests');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('labs');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('package_categories');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('patient_documents');
        Schema::dropIfExists('tests');
        Schema::dropIfExists('sub_departments');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('patients');
    }
};
