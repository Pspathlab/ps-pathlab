<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS report_view');
        DB::unprepared('DROP TABLE IF EXISTS report_view');

        DB::unprepared(<<<'SQL'
CREATE VIEW report_view AS
SELECT
    booking_tests.id AS record_id,
    booking_tests.booking_id AS booking_id,
    booking_tests.test_id AS test_id,
    booking_tests.test_status AS test_status,
    booking_tests.barcode AS barcode,
    booking_tests.priority AS priority,
    booking_tests.first_printed_by AS first_printed_by,
    booking_tests.first_printed_at AS first_printed_at,
    booking_tests.remove_header_footer AS remove_header_footer,
    booking_tests.sample_status AS sample_status,
    booking_tests.report_file AS report_file,
    booking_tests.report_uploaded_by AS report_uploaded_by,
    booking_tests.report_uploaded_at AS report_uploaded_at,
    booking_tests.report_approved_by AS report_approved_by,
    booking_tests.report_approved_at AS report_approved_at,
    booking_tests.report_status AS report_status,
    booking_tests.remark AS remark,
    booking_tests.created_at AS created_at,
    'test' AS type,
    NULL AS booking_test_id,
    bookings.order_id AS order_id,
    bookings.patient_id AS patient_id,
    bookings.lab_center_id AS lab_center_id,
    labs.name AS lab_name,
    CONCAT_WS(' ', patients.first_name, patients.middle_name, patients.last_name) AS patient_name,
    patients.gender AS gender,
    patients.mobile AS mobile,
    patients.uhid AS uhid,
    TIMESTAMPDIFF(YEAR, patients.dob, CURDATE()) AS age,
    tests.test_name AS test_name,
    tests.sample_type AS sample_type,
    departments.name AS department_name,
    sub_departments.name AS sub_department_name
FROM booking_tests
INNER JOIN bookings ON booking_tests.booking_id = bookings.id
INNER JOIN patients ON bookings.patient_id = patients.id
INNER JOIN tests ON booking_tests.test_id = tests.id
LEFT JOIN labs ON bookings.lab_center_id = labs.id
LEFT JOIN departments ON tests.department_id = departments.id
LEFT JOIN sub_departments ON tests.sub_department_id = sub_departments.id
UNION ALL
SELECT
    booking_test_items.id AS record_id,
    booking_tests.booking_id AS booking_id,
    booking_test_items.test_id AS test_id,
    booking_test_items.test_status AS test_status,
    booking_test_items.barcode AS barcode,
    booking_test_items.priority AS priority,
    booking_test_items.first_printed_by AS first_printed_by,
    booking_test_items.first_printed_at AS first_printed_at,
    booking_test_items.remove_header_footer AS remove_header_footer,
    booking_test_items.sample_status AS sample_status,
    booking_test_items.report_file AS report_file,
    booking_test_items.report_uploaded_by AS report_uploaded_by,
    booking_test_items.report_uploaded_at AS report_uploaded_at,
    booking_test_items.report_approved_by AS report_approved_by,
    booking_test_items.report_approved_at AS report_approved_at,
    booking_test_items.report_status AS report_status,
    booking_test_items.remark AS remark,
    booking_tests.created_at AS created_at,
    'package' AS type,
    booking_test_items.booking_test_id AS booking_test_id,
    bookings.order_id AS order_id,
    bookings.patient_id AS patient_id,
    bookings.lab_center_id AS lab_center_id,
    labs.name AS lab_name,
    CONCAT_WS(' ', patients.first_name, patients.middle_name, patients.last_name) AS patient_name,
    patients.gender AS gender,
    patients.mobile AS mobile,
    patients.uhid AS uhid,
    TIMESTAMPDIFF(YEAR, patients.dob, CURDATE()) AS age,
    tests.test_name AS test_name,
    tests.sample_type AS sample_type,
    departments.name AS department_name,
    sub_departments.name AS sub_department_name
FROM booking_test_items
INNER JOIN booking_tests ON booking_test_items.booking_test_id = booking_tests.id
INNER JOIN bookings ON booking_tests.booking_id = bookings.id
INNER JOIN patients ON bookings.patient_id = patients.id
INNER JOIN tests ON booking_test_items.test_id = tests.id
LEFT JOIN labs ON bookings.lab_center_id = labs.id
LEFT JOIN departments ON tests.department_id = departments.id
LEFT JOIN sub_departments ON tests.sub_department_id = sub_departments.id
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS report_view');
    }
};
