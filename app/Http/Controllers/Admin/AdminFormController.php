<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFormController extends Controller
{
    public function index(): View
    {
        $forms = Form::withCount('submissions')->latest()->paginate(15);
        return view('admin.forms.index', compact('forms'));
    }

    public function create(): View
    {
        return view('admin.forms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'agreement_text' => ['nullable', 'string'],
            'fields_json' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
        $fields = $this->decodeFieldsJson($request);
        Form::create([
            'title' => $request->title,
            'description' => $request->description,
            'agreement_text' => $request->input('agreement_text'),
            'fields' => $fields,
            'is_active' => $request->boolean('is_active', true),
        ]);
        return redirect()->route('admin.forms.index')->with('success', 'Form created successfully.');
    }

    public function edit(Form $form): View
    {
        return view('admin.forms.edit', compact('form'));
    }

    public function update(Request $request, Form $form): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'agreement_text' => ['nullable', 'string'],
            'fields_json' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);
        $fields = $this->decodeFieldsJson($request);
        $form->update([
            'title' => $request->title,
            'description' => $request->description,
            'agreement_text' => $request->input('agreement_text'),
            'fields' => $fields,
            'is_active' => $request->boolean('is_active', true),
        ]);
        return redirect()->route('admin.forms.index')->with('success', 'Form updated successfully.');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function decodeFieldsJson(Request $request): array
    {
        $raw = $request->input('fields_json');
        if ($raw === null || trim((string) $raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'fields_json' => __('Invalid JSON for fields.'),
            ]);
        }

        return $decoded;
    }

    public function destroy(Form $form): RedirectResponse
    {
        $form->delete();
        return redirect()->route('admin.forms.index')->with('success', 'Form deleted successfully.');
    }
}
