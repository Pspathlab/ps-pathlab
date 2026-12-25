<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_invoice_pdf_route_returns_pdf_content(): void
    {
        $patient = Patient::create([
            'uhid' => 'UHID-001',
            'title' => 'Mr',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mobile' => '9876543210',
            'email' => 'john@example.com',
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'appointment_type' => 'home_collection',
            'location' => 'delhi',
            'lab_id' => 1,
            'total_price' => 1200,
            'discount' => 100,
            'payment_status' => 'pending',
            'appointment_status' => 'pending',
        ]);

        $response = $this->get(route('appointments.invoice', ['appointment' => $appointment]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
