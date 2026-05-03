<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Training;
use App\Models\TrainingAssignment;
use App\Models\User;
use App\Services\TrainingAssignmentCompletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAttendanceController extends Controller
{
    public function index(): View
    {
        $trainings = Training::query()
            ->where('type', Training::TYPE_PHYSICAL)
            ->withCount(['assignments', 'attendances'])
            ->latest('starts_at')
            ->paginate(15);

        return view('admin.attendance.index', compact('trainings'));
    }

    public function edit(Training $training): View
    {
        abort_unless($training->isPhysical(), 404);

        $training->load('users');
        $volunteers = $this->volunteersForAttendanceSelect($training);
        $assignedIds = $training->users->pluck('id')->all();
        $presentIds = $training->attendances()->where('present', true)->pluck('user_id')->all();
        $defaultPresent = count($presentIds) > 0 ? $presentIds : $assignedIds;

        return view('admin.attendance.edit', compact('training', 'volunteers', 'defaultPresent'));
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        abort_unless($training->isPhysical(), 404);

        $request->validate([
            'present_volunteer_ids' => ['nullable', 'array'],
            'present_volunteer_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $presentIds = array_values(array_unique(array_map('intval', array_filter($request->input('present_volunteer_ids', [])))));

        if ($presentIds !== []) {
            $validCount = User::role('Volunteer')->whereIn('id', $presentIds)->count();
            if ($validCount !== count($presentIds)) {
                throw ValidationException::withMessages([
                    'present_volunteer_ids' => ['Each selected user must have the Volunteer role.'],
                ]);
            }
        }

        $present = collect($presentIds);
        $currentAssigned = $training->assignments()->pluck('user_id');

        foreach ($present->diff($currentAssigned) as $userId) {
            $training->users()->attach($userId, ['assigned_at' => now(), 'due_date' => null]);
        }

        $enrolledIds = $training->assignments()->pluck('user_id');
        foreach ($enrolledIds as $userId) {
            Attendance::updateOrCreate(
                ['training_id' => $training->id, 'user_id' => $userId],
                ['present' => $present->contains($userId)]
            );
        }

        $completionService = app(TrainingAssignmentCompletionService::class);
        foreach ($present as $userId) {
            $assignment = TrainingAssignment::query()
                ->where('training_id', $training->id)
                ->where('user_id', $userId)
                ->first();
            if ($assignment !== null) {
                $completionService->evaluateAndComplete($assignment);
            }
        }

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance saved. Enrollments are unchanged; presence has been updated for those marked.');
    }

    /**
     * @return Collection<int, User>
     */
    private function volunteersForAttendanceSelect(Training $training)
    {
        $volunteers = User::role('Volunteer')->orderBy('name')->get(['id', 'name', 'email']);
        $assignedIds = $training->assignments()->pluck('user_id');
        $extras = User::query()
            ->whereIn('id', $assignedIds)
            ->whereNotIn('id', $volunteers->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return $volunteers->concat($extras)->unique('id')->sortBy('name')->values();
    }
}
