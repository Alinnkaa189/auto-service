<?php

namespace App\Policies;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return match ($user->role) {
            'admin' => true,
            'master' => $application->master_id === $user->id,
            'client' => $application->user_id === $user->id,
            default => false,
        };
    }

    public function updateStatus(User $user, Application $application): bool
    {
        if ($user->role === 'admin') return true;
        return $user->role === 'master' && $application->master_id === $user->id;
    }

    public function review(User $user, Application $application): bool
    {
        return $user->role === 'client'
            && $application->user_id === $user->id
            && $application->status === ApplicationStatus::Completed
            && !$application->review()->exists();
    }
}