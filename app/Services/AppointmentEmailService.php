<?php

namespace App\Services;

use App\Helpers\Msg91Helper;
use App\Mail\AppointmentConfirmationMail;
use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentEmailService
{
    public static function sendPaymentLinkEmail(Appointment $appointment): bool
    {
        $appointment = Appointment::with(['patient'])->find($appointment->id);

        if (! $appointment || ! $appointment->patient) {
            return false;
        }

        $email = trim((string) $appointment->patient->email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email)->send(new \App\Mail\AppointmentPaymentLinkMail($appointment));

            return true;
        } catch (\Throwable $e) {
            Log::error('Appointment payment link email failed: '.$e->getMessage(), [
                'appointment_id' => $appointment->id,
                'email' => $email,
            ]);

            return false;
        }
    }

    public static function sendConfirmationInvoice(Appointment $appointment): bool
    {
        $appointment = Appointment::with([
            'patient',
            'lab',
            'items.labTestMapping.test',
            'items.directTest',
            'items.package',
        ])->find($appointment->id);

        if (! $appointment || ! $appointment->patient) {
            Log::warning('Appointment invoice email skipped: missing appointment or patient.', [
                'appointment_id' => $appointment?->id,
            ]);

            return false;
        }

        // Trigger MSG91 WhatsApp notification with invoice link
        try {
            Msg91Helper::sendAppointmentWhatsapp($appointment);
        } catch (\Throwable $waEx) {
            Log::error('Appointment WhatsApp notification failed: '.$waEx->getMessage(), [
                'appointment_id' => $appointment->id,
            ]);
        }

        $email = trim((string) $appointment->patient->email);
    
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::warning('Appointment invoice email skipped: missing or invalid patient email.', [
                'appointment_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
                'email' => $email,
            ]);

            return false;
        }

        try {
            Mail::to($email)->send(new AppointmentConfirmationMail($appointment));

            return true;
        } catch (\Throwable $e) {
            Log::error('Appointment invoice email failed: '.$e->getMessage(), [
                'appointment_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
                'email' => $email,
            ]);

            return false;
        }
    }

    public static function sendPaymentFailedEmail(Appointment $appointment): bool
    {
        $appointment = Appointment::with(['patient'])->find($appointment->id);

        if (! $appointment || ! $appointment->patient) {
            Log::warning('Appointment payment failed email skipped: missing appointment or patient.', [
                'appointment_id' => $appointment?->id,
            ]);

            return false;
        }

        $email = trim((string) $appointment->patient->email);
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email)->send(new \App\Mail\AppointmentPaymentFailedMail($appointment));

            return true;
        } catch (\Throwable $e) {
            Log::error('Appointment payment failed email error: '.$e->getMessage());

            return false;
        }
    }

    public static function sendPaymentSuccessEmail(Appointment $appointment): bool
    {
        $appointment = Appointment::with([
            'patient',
            'items.labTestMapping.test',
            'items.directTest',
            'items.package',
        ])->find($appointment->id);

        if (! $appointment || ! $appointment->patient) {
            return false;
        }

        $email = trim((string) $appointment->patient->email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email)->send(new \App\Mail\AppointmentPaymentSuccessMail($appointment));

            return true;
        } catch (\Throwable $e) {
            Log::error('Appointment payment success email failed: '.$e->getMessage(), [
                'appointment_id' => $appointment->id,
                'email' => $email,
            ]);

            return false;
        }
    }

    public static function sendExpiredEmail(Appointment $appointment): bool
    {
        $appointment = Appointment::with([
            'patient',
            'items.labTestMapping.test',
            'items.directTest',
            'items.package',
        ])->find($appointment->id);

        if (! $appointment || ! $appointment->patient) {
            return false;
        }

        $email = trim((string) $appointment->patient->email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email)->send(new \App\Mail\AppointmentExpiredMail($appointment));

            return true;
        } catch (\Throwable $e) {
            Log::error('Appointment expired email failed: '.$e->getMessage(), [
                'appointment_id' => $appointment->id,
                'email' => $email,
            ]);

            return false;
        }
    }
}
