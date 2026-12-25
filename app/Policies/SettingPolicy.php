<?php

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SettingPolicy
{
    public function view(User $user): bool
    {
        return $user->can('view site settings');
    }

    public function update(User $user, Setting $setting): bool
    {
        return $user->can('update site settings');
    }
}
