<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminFormSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = FormSubmission::query()
            ->with(['user', 'form'])
            ->where('status', FormSubmission::STATUS_SUBMITTED)
            ->latest();

        if ($request->filled('form_id')) {
            $query->where('form_id', $request->integer('form_id'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->whereHas('user', fn ($uq) => $uq->where('name', 'like', $q)->orWhere('email', 'like', $q));
        }

        $submissions = $query->paginate(20)->withQueryString();
        $forms = Form::orderBy('title')->get();

        return view('admin.form-submissions.index', compact('submissions', 'forms'));
    }

    public function create(): View
    {
        $forms = Form::orderBy('title')->get();
        $users = User::role('Volunteer')->orderBy('name')->get();

        return view('admin.form-submissions.create', compact('forms', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'form_id' => ['required', 'exists:forms,id'],
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('form_submissions', 'user_id')->where(fn ($q) => $q->where('form_id', $request->input('form_id'))),
            ],
            'data_json' => ['nullable', 'string'],
            'status' => ['required', Rule::in([FormSubmission::STATUS_DRAFT, FormSubmission::STATUS_SUBMITTED])],
            'submitted_at' => ['nullable', 'date'],
        ]);

        $data = $this->decodeDataJson($request->input('data_json'));

        $payload = [
            'form_id' => $validated['form_id'],
            'user_id' => $validated['user_id'],
            'data' => $data,
            'status' => $validated['status'],
            'submitted_at' => $validated['submitted_at'] ?? null,
        ];

        if ($payload['status'] === FormSubmission::STATUS_SUBMITTED && $payload['submitted_at'] === null) {
            $payload['submitted_at'] = now();
        }
        if ($payload['status'] === FormSubmission::STATUS_DRAFT) {
            $payload['submitted_at'] = null;
        }

        FormSubmission::create($payload);

        return redirect()->route('admin.form-submissions.index')->with('success', 'Submission created.');
    }

    public function show(FormSubmission $formSubmission): View
    {
        $formSubmission->load(['user', 'form']);

        return view('admin.form-submissions.show', compact('formSubmission'));
    }

    public function edit(FormSubmission $formSubmission): View
    {
        $formSubmission->load(['user', 'form']);
        $forms = Form::orderBy('title')->get();
        $users = User::role('Volunteer')->orderBy('name')->get();

        return view('admin.form-submissions.edit', compact('formSubmission', 'forms', 'users'));
    }

    public function update(Request $request, FormSubmission $formSubmission): RedirectResponse
    {
        $validated = $request->validate([
            'form_id' => ['required', 'exists:forms,id'],
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('form_submissions', 'user_id')
                    ->where(fn ($q) => $q->where('form_id', $request->input('form_id')))
                    ->ignore($formSubmission->id),
            ],
            'data_json' => ['nullable', 'string'],
            'status' => ['required', Rule::in([FormSubmission::STATUS_DRAFT, FormSubmission::STATUS_SUBMITTED])],
            'submitted_at' => ['nullable', 'date'],
        ]);

        $data = $this->decodeDataJson($request->input('data_json'));

        $payload = [
            'form_id' => $validated['form_id'],
            'user_id' => $validated['user_id'],
            'data' => $data,
            'status' => $validated['status'],
            'submitted_at' => $validated['submitted_at'] ?? null,
        ];

        if ($payload['status'] === FormSubmission::STATUS_SUBMITTED && $payload['submitted_at'] === null) {
            $payload['submitted_at'] = $formSubmission->submitted_at ?? now();
        }
        if ($payload['status'] === FormSubmission::STATUS_DRAFT) {
            $payload['submitted_at'] = null;
        }

        $formSubmission->update($payload);

        return redirect()->route('admin.form-submissions.show', $formSubmission)->with('success', 'Submission updated.');
    }

    public function destroy(FormSubmission $formSubmission): RedirectResponse
    {
        if ($formSubmission->volunteer_signature_path) {
            Storage::disk('public')->delete($formSubmission->volunteer_signature_path);
        }
        if ($formSubmission->admin_signature_path) {
            Storage::disk('public')->delete($formSubmission->admin_signature_path);
        }
        $formSubmission->delete();

        return redirect()->route('admin.form-submissions.index')->with('success', 'Submission deleted.');
    }

    public function uploadAdminSignature(Request $request, FormSubmission $formSubmission): RedirectResponse
    {
        Gate::authorize('uploadAdminSignature', $formSubmission);

        $request->validate([
            'admin_signature' => ['required', 'file', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'],
        ]);

        if ($formSubmission->admin_signature_path) {
            Storage::disk('public')->delete($formSubmission->admin_signature_path);
        }

        $path = $request->file('admin_signature')->store('form-signatures/admin', 'public');
        $formSubmission->update(['admin_signature_path' => $path]);

        return redirect()->back()->with('success', 'Admin signature saved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeDataJson(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data_json' => __('Invalid JSON for submission data.'),
            ]);
        }

        return $decoded;
    }
}
