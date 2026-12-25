<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Subscription;

class UserObserver
{
    /**
     * Handle the User "saved" event.
     */
    public function saved(User $user): void
    {
        $this->syncSubscription($user->email);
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
