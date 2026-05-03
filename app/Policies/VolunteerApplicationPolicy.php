<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VolunteerApplication;

class VolunteerApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin');
    }

    public function view(User $user, VolunteerApplication $volunteerApplication): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->id === $volunteerApplication->user_id;
    }

    public function update(User $user, VolunteerApplication $volunteerApplication): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->id === $volunteerApplication->user_id && $volunteerApplication->isDraft();
    }

    public function finalize(User $user, VolunteerApplication $volunteerApplication): bool
    {
        return $user->id === $volunteerApplication->user_id && $volunteerApplication->isDraft();
    }
}
