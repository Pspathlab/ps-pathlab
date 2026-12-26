<?php

namespace App\Policies;

use App\Models\HomeAnnouncement;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class HomeAnnouncementPolicy
{
    public function view(User $user, HomeAnnouncement $announcement): bool
    {
        return $user->can('view_home_announcement');
    }

    public function update(User $user, HomeAnnouncement $announcement): bool
    {
        return $user->can('update_home_announcement');
    }
}
