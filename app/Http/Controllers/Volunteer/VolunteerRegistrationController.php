<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use App\Support\VolunteerRegistrationDefinition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VolunteerRegistrationController extends Controller
{
    public function show(Request $request): View
    {
        $application = VolunteerApplication::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'application_data' => [],
                'status' => VolunteerApplication::STATUS_DRAFT,
            ]
        );

        Gate::authorize('view', $application);

        $readOnly = $application->isSubmitted();
        $fields = VolunteerRegistrationDefinition::fields();
        $title = VolunteerRegistrationDefinition::title();
        $description = VolunteerRegistrationDefinition::description();

        $data = $application->application_data ?? [];

        return view('volunteer.forms.volunteer-registration', compact(
            'application',
            'readOnly',
            'fields',
            'title',
            'description',
            'data'
        ));
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'submit_action' => ['required', Rule::in(['draft', 'finalize'])],
        ]);

        $application = VolunteerApplication::where('user_id', $request->user()->id)->firstOrFail();

        $fields = VolunteerRegistrationDefinition::fields();

        if ($request->input('submit_action') === 'draft') {
            Gate::authorize('update', $application);

            $payload = $this->validatedFieldData($request, $fields);
            $application->update(['application_data' => $payload]);

            return redirect()->route('volunteer.forms.volunteer-registration')
                ->with('success', 'Draft saved.');
        }

        Gate::authorize('finalize', $application);

        $request->validate([
            'signature' => ['required', 'file', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'],
        ]);

        $payload = $this->validatedFieldData($request, $fields);

        if ($application->volunteer_signature_path) {
            Storage::disk('public')->delete($application->volunteer_signature_path);
        }

        $path = $request->file('signature')->store('volunteer-registration-signatures', 'public');

        $application->update([
            'application_data' => $payload,
            'volunteer_signature_path' => $path,
            'status' => VolunteerApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return redirect()->route('volunteer.forms.volunteer-registration')
            ->with('success', 'Registration submitted successfully.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    private function validatedFieldData(Request $request, array $fields): array
    {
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
