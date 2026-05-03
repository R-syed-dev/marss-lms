<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VolunteerFormController extends Controller
{
    public function fill(Request $request): View
    {
        $form = Form::active()->orderBy('id')->first();
        if (! $form) {
            return view('volunteer.forms.no-form');
        }

        $submission = FormSubmission::firstOrCreate(
            [
                'form_id' => $form->id,
                'user_id' => $request->user()->id,
            ],
            [
                'data' => [],
                'status' => FormSubmission::STATUS_DRAFT,
            ]
        );

        Gate::authorize('view', $submission);

        $readOnly = $submission->isSubmitted();

        return view('volunteer.forms.fill', compact('form', 'submission', 'readOnly'));
    }

    public function fillSubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'submit_action' => ['required', Rule::in(['draft', 'finalize'])],
        ]);

        $form = Form::active()->orderBy('id')->first();
        if (! $form) {
            return redirect()->route('volunteer.forms.fill')->with('error', 'No active form.');
        }

        $submission = FormSubmission::where('form_id', $form->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($request->input('submit_action') === 'draft') {
            Gate::authorize('update', $submission);

            $data = $this->validatedFieldData($request, $form);
            $submission->update(['data' => $data]);

            return redirect()->route('volunteer.forms.fill')->with('success', 'Draft saved.');
        }

        Gate::authorize('finalize', $submission);

        if (trim((string) $form->agreement_text) === '') {
            return redirect()->route('volunteer.forms.fill')->with('error', 'This form is not configured for final submission yet.');
        }

        $request->validate([
            'agree' => ['accepted'],
            'signature' => ['required', 'file', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'],
        ]);

        $data = $this->validatedFieldData($request, $form);

        if ($submission->volunteer_signature_path) {
            Storage::disk('public')->delete($submission->volunteer_signature_path);
        }

        $path = $request->file('signature')->store('form-signatures/volunteer', 'public');

        $submission->update([
            'data' => $data,
            'volunteer_signature_path' => $path,
            'status' => FormSubmission::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return redirect()->route('volunteer.forms.fill')->with('success', 'Form submitted successfully.');
    }

    public function submissionsIndex(Request $request): View
    {
        $submissions = FormSubmission::query()
            ->where('user_id', $request->user()->id)
            ->with('form')
            ->latest()
            ->paginate(15);

        return view('volunteer.forms.submissions', compact('submissions'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedFieldData(Request $request, Form $form): array
    {
        $fields = $form->fields ?? [];
        $rules = [];
        $attributes = [];

        $hidden = [];

        foreach ($fields as $field) {
            if (! is_array($field) || empty($field['name'])) {
                continue;
            }
            $name = (string) $field['name'];
            $key = 'field_'.$name;
            $attributes[$key] = $field['label'] ?? $name;
            $type = $field['type'] ?? 'text';
            $required = ! empty($field['required']);

            if ($this->isFieldHidden($field, $request)) {
                $hidden[$name] = true;
                $rules[$key] = $type === 'checkbox' ? ['nullable', 'boolean'] : ['nullable'];
                continue;
            }

            $fieldRules = match ($type) {
                'textarea' => $required ? ['required', 'string'] : ['nullable', 'string'],
                'select' => $this->selectRules($field, $required),
                'checkbox' => ['nullable', 'boolean'],
                default => $required ? ['required', 'string', 'max:2000'] : ['nullable', 'string', 'max:2000'],
            };

            $rules[$key] = $fieldRules;
        }

        $validated = $request->validate($rules, [], $attributes);
        $out = [];
        foreach ($fields as $field) {
            if (! is_array($field) || empty($field['name'])) {
                continue;
            }
            $name = (string) $field['name'];
            $key = 'field_'.$name;
            $type = $field['type'] ?? 'text';

            if (isset($hidden[$name])) {
                $out[$name] = $type === 'checkbox' ? false : null;

                continue;
            }

            if (! array_key_exists($key, $validated)) {
                continue;
            }
            if ($type === 'checkbox') {
                $out[$name] = (bool) ($validated[$key] ?? false);
            } else {
                $out[$name] = $validated[$key] ?? null;
            }
        }

        return $out;
    }

    /**
     * Determine whether a field with a show_if rule should be hidden based
     * on the current request input. Fields without show_if are always visible.
     *
     * @param  array<string, mixed>  $field
     */
    private function isFieldHidden(array $field, Request $request): bool
    {
        $showIf = $field['show_if'] ?? null;
        if (! is_array($showIf) || empty($showIf['field'])) {
            return false;
        }

        $parentKey = 'field_'.$showIf['field'];
        $parentValue = (string) ($request->input($parentKey) ?? '');
        $expected = (string) ($showIf['value'] ?? '');

        return $parentValue !== $expected;
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array<int, mixed>
     */
    private function selectRules(array $field, bool $required): array
    {
        if (! empty($field['options']) && is_array($field['options'])) {
            $opts = array_values(array_map('strval', $field['options']));

            return $required ? ['required', Rule::in($opts)] : ['nullable', Rule::in($opts)];
        }

        return $required ? ['required', 'string', 'max:2000'] : ['nullable', 'string', 'max:2000'];
    }
}
