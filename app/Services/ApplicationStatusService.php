<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ApplicationStatusService
{
    public function change(
        Application $application,
        ApplicationStatus $target,
        ?User $master = null,
        ?string $comment = null
    ): Application {
        if (! $application->status->canTransitionTo($target)) {
            throw ValidationException::withMessages([
                'status' => 'Недопустимый переход: ' . $application->status->label() . ' → ' . $target->label() . '.',
            ]);
        }

        if ($target === ApplicationStatus::Assigned) {
            if (is_null($master)) {
                throw ValidationException::withMessages(['master_id' => 'Для назначения нужно выбрать мастера.']);
            }
            if (! $master->isMaster() || ! $master->is_active) {
                throw ValidationException::withMessages(['master_id' => 'Выбранный пользователь не является активным мастером.']);
            }
            $application->master_id = $master->id;
        }

        if ($target === ApplicationStatus::New) {
            $application->master_id = null;
            $comment = $comment ?: 'Мастер снят администратором.';
        }

        $application->status = $target;
        if (! is_null($comment)) {
            $application->comment = $comment;
        }

        $application->save();
        return $application;
    }
}