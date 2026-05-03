<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Training;
use App\Models\TrainingAssignment;
use App\Models\TrainingModule;
use App\Models\TrainingProgress;

class TrainingAssignmentCompletionService
{
    public function evaluateAndComplete(TrainingAssignment $assignment): void
    {
        if ($assignment->completed_at !== null) {
            return;
        }

        $training = $assignment->training;
        $eligible = match ($training->type) {
            Training::TYPE_INTERNAL => $this->allModulesCompleted($assignment),
            Training::TYPE_PHYSICAL => $this->physicalAttendanceSatisfied($assignment),
            Training::TYPE_EXTERNAL_LINK => false,
            default => false,
        };

        if (! $eligible) {
            return;
        }

        $assignment->forceFill(['completed_at' => now()])->save();
    }

    public function markCompleteFromExternalApproval(TrainingAssignment $assignment): void
    {
        if ($assignment->completed_at === null) {
            $assignment->forceFill(['completed_at' => now()])->save();
        }
    }

    public function allModulesCompleted(TrainingAssignment $assignment): bool
    {
        $training = $assignment->training;
        if ($training->type !== Training::TYPE_INTERNAL) {
            return false;
        }

        $modules = $training->orderedModulesForStepProgress();
        if ($modules->isEmpty()) {
            return false;
        }

        foreach ($modules as $module) {
            if (! $this->moduleProgressIsDone($assignment, $module)) {
                return false;
            }
        }

        return true;
    }

    private function moduleProgressIsDone(TrainingAssignment $assignment, TrainingModule $module): bool
    {
        $row = TrainingProgress::query()
            ->where('training_assignment_id', $assignment->id)
            ->where('training_module_id', $module->id)
            ->first();

        if ($row === null) {
            return false;
        }

        return $row->completed_at !== null || (int) $row->progress_percent >= 100;
    }

    private function physicalAttendanceSatisfied(TrainingAssignment $assignment): bool
    {
        if ($assignment->training->type !== Training::TYPE_PHYSICAL) {
            return false;
        }

        return Attendance::query()
            ->where('training_id', $assignment->training_id)
            ->where('user_id', $assignment->user_id)
            ->where('present', true)
            ->exists();
    }
}
