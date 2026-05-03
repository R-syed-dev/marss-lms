<?php

namespace App\Policies;

use App\Models\FormSubmission;
use App\Models\User;

class FormSubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasRole('Volunteer');
    }

    public function view(User $user, FormSubmission $formSubmission): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->id === $formSubmission->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Admin');
    }

    public function update(User $user, FormSubmission $formSubmission): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->id === $formSubmission->user_id && $formSubmission->isDraft();
    }

    public function delete(User $user, FormSubmission $formSubmission): bool
    {
        return $user->hasRole('Admin');
    }

    public function finalize(User $user, FormSubmission $formSubmission): bool
    {
        return $user->id === $formSubmission->user_id && $formSubmission->isDraft();
    }

    public function uploadAdminSignature(User $user, FormSubmission $formSubmission): bool
    {
        return $user->hasRole('Admin');
    }
}
