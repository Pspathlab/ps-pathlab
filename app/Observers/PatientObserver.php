<?php

namespace App\Observers;

use App\Models\Patient;
use App\Models\Subscription;

class PatientObserver
{
    /**
     * Handle the Patient "saved" event.
     */
    public function saved(Patient $patient): void
    {
        $this->syncSubscription($patient->email);
    }

    /**
     * Sync email with subscriptions table if valid and not already subscribed.
     */
    protected function syncSubscription(?string $email): void
    {
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $normalizedEmail = strtolower(trim($email));

            Subscription::firstOrCreate(
                ['email' => $normalizedEmail],
                ['is_active' => true]
            );
        }
    }
}
