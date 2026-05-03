<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Training;
use App\Models\TrainingModule;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminTrainingController extends Controller
{
    private const VIDEO_MAX_KB = 102400;

    public function index(): View
    {
        $trainings = Training::withCount('assignments')->latest()->paginate(15);

        return view('admin.trainings.index', compact('trainings'));
    }

    public function create(): View
    {
        $volunteers = $this->volunteersForTrainingForm();

        return view('admin.trainings.create', compact('volunteers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->validateTraining($request, null);

        DB::transaction(function () use ($request) {
            $data = $this->trainingPayload($request);
            if ($request->hasFile('document')) {
                $data = array_merge($data, $this->storeUploadedDocument($request));
            }
            $training = Training::create($data);

            if ($request->input('type') === Training::TYPE_INTERNAL) {
                $this->syncInternalSessions($training, $request);
            }

            if ($request->input('type') === Training::TYPE_PHYSICAL) {
                $this->syncVolunteerAssignments($training, $this->assertVolunteerIds($request));
            }
        });

        return redirect()->route('admin.trainings.index')->with('success', 'Training created successfully.');
    }

    public function edit(Training $training): View
    {
        $training->load(['users', 'sessions.modules']);
        $volunteers = $this->volunteersForTrainingForm($training);

        return view('admin.trainings.edit', compact('training', 'volunteers'));
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        $this->validateTraining($request, $training);

        DB::transaction(function () use ($request, $training) {
            if ($request->input('type') !== Training::TYPE_PHYSICAL) {
                Attendance::where('training_id', $training->id)->delete();
                $training->users()->sync([]);
            }

            if (! $this->trainingTypeUsesSessions($request->input('type'))) {
                $this->purgeTrainingSessions($training);
            }

            $data = $this->trainingPayload($request);

            if ($request->hasFile('document')) {
                $training->purgeDocumentFromDisk();
                $data = array_merge($data, $this->storeUploadedDocument($request));
            } elseif ($request->boolean('remove_document')) {
                $training->purgeDocumentFromDisk();
                $data['document_path'] = null;
                $data['document_original_name'] = null;
            }

            $training->update($data);

            if ($request->input('type') === Training::TYPE_INTERNAL) {
                $this->syncInternalSessions($training, $request);
            }

            if ($request->input('type') === Training::TYPE_PHYSICAL) {
                $this->syncVolunteerAssignments($training, $this->assertVolunteerIds($request));
            }
        });

        return redirect()->route('admin.trainings.index')->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        $training->delete();

        return redirect()->route('admin.trainings.index')->with('success', 'Training deleted successfully.');
    }

    private function validateTraining(Request $request, ?Training $training): void
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:external_link,internal,physical'],
            'external_url' => ['nullable', 'url'],
            'is_active' => ['boolean'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date', 'required_with:ends_at'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'volunteer_ids' => ['nullable', 'array'],
            'volunteer_ids.*' => ['integer', 'exists:users,id'],
            'document' => ['nullable', 'file', 'max:20480', 'mimes:pdf,doc,docx,ppt,pptx,odp,ods,odt,xls,xlsx,zip,txt,jpeg,jpg,png,gif,webp'],
            'remove_document' => ['nullable', 'boolean'],
        ]);

        if ($request->input('type') === Training::TYPE_PHYSICAL) {
            $request->validate([
                'location' => ['required', 'string', 'max:255'],
                'starts_at' => ['required', 'date'],
            ]);
        }

        if (in_array($request->input('type'), [Training::TYPE_EXTERNAL_LINK, Training::TYPE_PHYSICAL], true)) {
            $request->validate([
                'sessions' => ['sometimes', 'array', 'max:0'],
            ]);
        }

        if ($request->input('type') === Training::TYPE_INTERNAL) {
            $sessionRules = [
                'sessions' => ['required', 'array', 'min:1'],
                'sessions.*.title' => ['required', 'string', 'max:255'],
                'sessions.*.content' => ['nullable', 'string'],
                'sessions.*.youtube_urls_text' => ['nullable', 'string', 'max:65535'],
                'sessions.*.videos' => ['nullable', 'array'],
                'sessions.*.videos.*' => ['file', 'max:'.self::VIDEO_MAX_KB, 'mimes:mp4,webm,mov,avi,mkv'],
                'sessions.*.ppts' => ['nullable', 'array'],
                'sessions.*.ppts.*' => ['file', 'max:20480', 'mimes:ppt,pptx'],
                'sessions.*.pdfs' => ['nullable', 'array'],
                'sessions.*.pdfs.*' => ['file', 'max:20480', 'mimes:pdf'],
            ];

            if ($training === null) {
                $sessionRules['sessions.*.id'] = ['prohibited'];
                $sessionRules['sessions.*.remove_module_ids'] = ['prohibited'];
            } else {
                $sessionRules['sessions.*.id'] = [
                    'nullable',
                    'integer',
                    Rule::exists('training_sessions', 'id')->where('training_id', $training->id),
                ];
                $sessionRules['sessions.*.remove_module_ids'] = ['nullable', 'array'];
                $sessionRules['sessions.*.remove_module_ids.*'] = ['integer', 'exists:training_modules,id'];
            }

            $request->validate($sessionRules);

            if ($training !== null) {
                foreach ($request->input('sessions', []) as $sIndex => $sessionRow) {
                    foreach ($sessionRow['remove_module_ids'] ?? [] as $mid) {
                        $exists = TrainingModule::query()
                            ->where('id', $mid)
                            ->where('training_id', $training->id)
                            ->exists();
                        if (! $exists) {
                            throw ValidationException::withMessages([
                                "sessions.$sIndex.remove_module_ids" => ['Invalid module selection.'],
                            ]);
                        }
                    }
                }
            }
        }
    }

    private function trainingPayload(Request $request): array
    {
        $externalUrl = $request->external_url;
        if ($request->input('type') === Training::TYPE_INTERNAL) {
            $externalUrl = null;
        }

        $base = [
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'external_url' => $externalUrl,
            'is_active' => $request->boolean('is_active', true),
        ];

        $base['starts_at'] = $request->starts_at ?: null;
        $base['ends_at'] = $request->ends_at ?: null;

        if ($request->input('type') === Training::TYPE_PHYSICAL) {
            $base['location'] = $request->location;
        } else {
            $base['location'] = null;
        }

        return $base;
    }

    private function trainingTypeUsesSessions(?string $type): bool
    {
        return $type === Training::TYPE_INTERNAL;
    }

    private function purgeTrainingSessions(Training $training): void
    {
        $training->loadMissing('sessions.modules');
        foreach ($training->sessions as $session) {
            foreach ($session->modules as $module) {
                $module->purgeFileFromDisk();
            }
        }
        TrainingSession::query()->where('training_id', $training->id)->delete();
    }

    private function syncInternalSessions(Training $training, Request $request): void
    {
        $sessionsData = $request->input('sessions', []);

        $existingIds = TrainingSession::query()->where('training_id', $training->id)->pluck('id');
        $keepIds = collect($sessionsData)->pluck('id')->filter(fn ($id) => $id !== null && $id !== '' && $id !== '0')->map(fn ($id) => (int) $id)->unique();
        $removeIds = $existingIds->diff($keepIds);
        $sessionsToRemove = TrainingSession::query()
            ->where('training_id', $training->id)
            ->whereIn('id', $removeIds)
            ->with('modules')
            ->get();
        foreach ($sessionsToRemove as $session) {
            foreach ($session->modules as $module) {
                $module->purgeFileFromDisk();
            }
            $session->delete();
        }

        foreach ($sessionsData as $index => $row) {
            $sessionId = isset($row['id']) && $row['id'] !== '' && $row['id'] !== '0' ? (int) $row['id'] : null;
            if ($sessionId && TrainingSession::query()->where('training_id', $training->id)->where('id', $sessionId)->exists()) {
                $session = TrainingSession::query()->findOrFail($sessionId);
                $session->update([
                    'title' => $row['title'],
                    'content' => $row['content'] ?? null,
                    'sort_order' => $index,
                ]);
            } else {
                $session = TrainingSession::query()->create([
                    'training_id' => $training->id,
                    'title' => $row['title'],
                    'content' => $row['content'] ?? null,
                    'sort_order' => $index,
                ]);
            }

            foreach ($row['remove_module_ids'] ?? [] as $mid) {
                $mid = (int) $mid;
                $module = TrainingModule::query()
                    ->where('training_id', $training->id)
                    ->where('training_session_id', $session->id)
                    ->where('id', $mid)
                    ->first();
                if ($module) {
                    $module->purgeFileFromDisk();
                    $module->delete();
                }
            }

            $order = (int) (TrainingModule::query()->where('training_session_id', $session->id)->max('order') ?? -1);

            $videoFiles = $request->file("sessions.$index.videos", []) ?: [];
            foreach ($videoFiles as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $order++;
                $path = $file->store('training-session-media', 'public');
                TrainingModule::query()->create([
                    'training_id' => $training->id,
                    'training_session_id' => $session->id,
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'Video',
                    'order' => $order,
                    'type' => TrainingModule::TYPE_VIDEO,
                    'file_path' => $path,
                    'youtube_url' => null,
                    'content' => null,
                ]);
            }

            $pptFiles = $request->file("sessions.$index.ppts", []) ?: [];
            foreach ($pptFiles as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $order++;
                $path = $file->store('training-session-media', 'public');
                TrainingModule::query()->create([
                    'training_id' => $training->id,
                    'training_session_id' => $session->id,
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'Presentation',
                    'order' => $order,
                    'type' => TrainingModule::TYPE_PPT,
                    'file_path' => $path,
                    'youtube_url' => null,
                    'content' => null,
                ]);
            }

            $pdfFiles = $request->file("sessions.$index.pdfs", []) ?: [];
            foreach ($pdfFiles as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $order++;
                $path = $file->store('training-session-media', 'public');
                TrainingModule::query()->create([
                    'training_id' => $training->id,
                    'training_session_id' => $session->id,
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'PDF',
                    'order' => $order,
                    'type' => TrainingModule::TYPE_PDF,
                    'file_path' => $path,
                    'youtube_url' => null,
                    'content' => null,
                ]);
            }

            $youtubeLines = preg_split('/\r\n|\r|\n/', (string) ($row['youtube_urls_text'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($youtubeLines as $url) {
                $url = trim($url);
                if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
                    continue;
                }
                $order++;
                TrainingModule::query()->create([
                    'training_id' => $training->id,
                    'training_session_id' => $session->id,
                    'title' => 'YouTube',
                    'order' => $order,
                    'type' => TrainingModule::TYPE_YOUTUBE,
                    'file_path' => null,
                    'youtube_url' => $url,
                    'content' => null,
                ]);
            }
        }
    }

    /**
     * @return array<int>
     */
    private function assertVolunteerIds(Request $request): array
    {
        $ids = array_values(array_unique(array_map('intval', array_filter($request->input('volunteer_ids', [])))));
        if ($ids === []) {
            return [];
        }

        $validCount = User::role('Volunteer')->whereIn('id', $ids)->count();
        if ($validCount !== count($ids)) {
            throw ValidationException::withMessages([
                'volunteer_ids' => ['Each selected user must have the Volunteer role.'],
            ]);
        }

        return $ids;
    }

    /**
     * @param  array<int>  $userIds
     */
    private function syncVolunteerAssignments(Training $training, array $userIds): void
    {
        $sync = [];
        foreach ($userIds as $id) {
            $sync[$id] = ['assigned_at' => now(), 'due_date' => null];
        }
        $training->users()->sync($sync);
    }

    /**
     * @return Collection<int, User>
     */
    private function volunteersForTrainingForm(?Training $training = null)
    {
        $volunteers = User::role('Volunteer')->orderBy('name')->get(['id', 'name', 'email']);
        if ($training === null) {
            return $volunteers;
        }

        $assignedIds = $training->assignments()->pluck('user_id');
        $extras = User::query()
            ->whereIn('id', $assignedIds)
            ->whereNotIn('id', $volunteers->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return $volunteers->concat($extras)->unique('id')->sortBy('name')->values();
    }

    /**
     * @return array{document_path: string, document_original_name: string}
     */
    private function storeUploadedDocument(Request $request): array
    {
        $file = $request->file('document');
        $path = $file->store('training-documents', 'public');

        return [
            'document_path' => $path,
            'document_original_name' => $file->getClientOriginalName(),
        ];
    }
}
