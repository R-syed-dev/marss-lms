<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Training;
use App\Models\TrainingAssignment;
use App\Models\TrainingModule;
use App\Models\TrainingProgress;
use App\Services\TrainingAssignmentCompletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class VolunteerTrainingController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $assignments = $user
            ->trainingAssignments()
            ->with(['training.sessions.modules', 'training.modules', 'progressRecords', 'certificates'])
            ->latest('assigned_at')
            ->get();

        $availableTrainings = Training::query()
            ->forVolunteerCatalog((int) $user->id)
            ->latest('starts_at')
            ->get();

        return view('volunteer.trainings.index', compact('assignments', 'availableTrainings'));
    }

    public function enroll(Training $training): RedirectResponse
    {
        $user = auth()->user();

        if (TrainingAssignment::query()
            ->where('training_id', $training->id)
            ->where('user_id', $user->id)
            ->exists()) {
            return redirect()
                ->route('volunteer.trainings.index')
                ->with('error', 'You are already enrolled in this training.');
        }

        if (! $training->enrollmentOpenForVolunteer()) {
            return redirect()
                ->route('volunteer.trainings.index')
                ->with('error', 'This training is not open for enrollment.');
        }

        TrainingAssignment::query()->create([
            'training_id' => $training->id,
            'user_id' => $user->id,
            'assigned_at' => now(),
            'due_date' => null,
        ]);

        return redirect()
            ->route('volunteer.trainings.index')
            ->with('success', 'You are now enrolled in “'.$training->title.'”.');
    }

    public function show(Request $request, TrainingAssignment $assignment): View|RedirectResponse
    {
        $this->authorizeAssignment($assignment);

        $assignment->load(['training.sessions.modules', 'progressRecords', 'certificates']);
        $training = $assignment->training;

        $orderedModules = $training->orderedModulesForStepProgress();
        $progressByModuleId = $assignment->progressRecords->keyBy('training_module_id');

        $selectedModule = null;
        $selectedIdx = null;
        $currentIdx = null;

        if ($training->type === Training::TYPE_INTERNAL && $orderedModules->isNotEmpty()) {
            $currentIdx = $this->firstIncompleteModuleIndex($orderedModules, $progressByModuleId);
            $selectedIdx = $currentIdx;
            $selectedModule = $orderedModules->get($currentIdx);

            $requested = $request->query('module');
            if ($requested !== null && $requested !== '') {
                $requestedId = (int) $requested;
                $foundIdx = $orderedModules->search(
                    fn (TrainingModule $m) => (int) $m->id === $requestedId
                );
                if ($foundIdx === false) {
                    abort(404);
                }
                if ((int) $foundIdx > (int) $currentIdx) {
                    return redirect()
                        ->route('volunteer.trainings.show', $assignment)
                        ->with('error', 'That step is not available yet.');
                }
                $selectedIdx = (int) $foundIdx;
                $selectedModule = $orderedModules->get($selectedIdx);
            }
        }

        $externalCertificates = $assignment->certificates
            ->where('kind', Certificate::KIND_EXTERNAL_PROOF)
            ->sortByDesc('created_at')
            ->values();

        $attendance = null;
        if ($training->type === Training::TYPE_PHYSICAL) {
            $attendance = $training->attendances()->where('user_id', $assignment->user_id)->first();
        }

        return view('volunteer.trainings.show', compact(
            'assignment',
            'training',
            'orderedModules',
            'progressByModuleId',
            'externalCertificates',
            'attendance',
            'selectedModule',
            'selectedIdx',
            'currentIdx'
        ));
    }

    public function completeModule(
        TrainingAssignment $assignment,
        TrainingModule $module,
        TrainingAssignmentCompletionService $completionService
    ): RedirectResponse {
        $this->authorizeAssignment($assignment);

        $training = $assignment->training;
        abort_unless(
            $training->type === Training::TYPE_INTERNAL,
            404
        );

        if (! $training->learningContentAvailable() && ! $assignment->isComplete()) {
            return redirect()
                ->route('volunteer.trainings.show', $assignment)
                ->with('error', 'This training content is not available yet.');
        }

        $ordered = $training->orderedModulesForStepProgress();
        abort_unless($ordered->contains('id', $module->id), 404);
        abort_unless((int) $module->training_id === (int) $training->id, 404);

        foreach ($ordered as $m) {
            if ((int) $m->id === (int) $module->id) {
                break;
            }
            if (! $this->moduleIsDone($assignment, $m)) {
                return redirect()
                    ->back()
                    ->with('error', 'Complete the previous steps first.');
            }
        }

        TrainingProgress::query()->updateOrCreate(
            [
                'training_assignment_id' => $assignment->id,
                'training_module_id' => $module->id,
            ],
            [
                'progress_percent' => 100,
                'completed_at' => now(),
            ]
        );

        $completionService->evaluateAndComplete($assignment->fresh());

        return redirect()
            ->route('volunteer.trainings.show', $assignment)
            ->with('success', 'Step marked complete.');
    }

    public function storeExternalCertificate(Request $request, TrainingAssignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($assignment);

        $training = $assignment->training;
        abort_unless($training->type === Training::TYPE_EXTERNAL_LINK, 404);

        if (! $training->learningContentAvailable() && ! $assignment->isComplete()) {
            return redirect()
                ->route('volunteer.trainings.show', $assignment)
                ->with('error', 'This training content is not available yet.');
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        Certificate::query()
            ->where('training_assignment_id', $assignment->id)
            ->where('kind', Certificate::KIND_EXTERNAL_PROOF)
            ->where('status', Certificate::STATUS_PENDING)
            ->get()
            ->each(fn (Certificate $c) => $c->delete());

        $file = $validated['certificate'];
        $path = $file->store('volunteer-external-certificates', 'public');
        $title = $validated['title'] ?: ('External proof: '.$training->title);

        Certificate::query()->create([
            'user_id' => $assignment->user_id,
            'training_id' => $training->id,
            'training_assignment_id' => $assignment->id,
            'title' => $title,
            'kind' => Certificate::KIND_EXTERNAL_PROOF,
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'status' => Certificate::STATUS_PENDING,
        ]);

        return redirect()
            ->route('volunteer.trainings.show', $assignment)
            ->with('success', 'Certificate uploaded. An administrator will review it.');
    }

    /**
     * Index of the first module not marked complete, or last index when all are complete.
     *
     * @param  Collection<int, TrainingModule>  $orderedModules
     * @param  Collection<int|string, TrainingProgress>  $progressByModuleId
     */
    private function firstIncompleteModuleIndex(Collection $orderedModules, Collection $progressByModuleId): int
    {
        foreach ($orderedModules as $idx => $m) {
            $pr = $progressByModuleId->get($m->id);
            $done = $pr && ($pr->completed_at !== null || (int) $pr->progress_percent >= 100);
            if (! $done) {
                return (int) $idx;
            }
        }

        return max(0, $orderedModules->count() - 1);
    }

    private function authorizeAssignment(TrainingAssignment $assignment): void
    {
        abort_unless((int) $assignment->user_id === (int) auth()->id(), 403);
    }

    private function moduleIsDone(TrainingAssignment $assignment, TrainingModule $module): bool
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
}
