@extends('layouts.volunteer')
@section('title', $form->title)
@section('heading', $form->title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('volunteer.forms.fill') }}">Form</a></li>
<li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($form->title, 40) }}</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

@php
    $data = $submission->data ?? [];
@endphp

<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">Your details</h5></div>
    <div class="card-body row">
        <div class="col-md-6 mb-2"><strong>Name</strong><br>{{ auth()->user()->name }}</div>
        <div class="col-md-6 mb-2"><strong>Date</strong><br>
            @if($submission->isSubmitted() && $submission->submitted_at)
                {{ $submission->submitted_at->timezone(config('app.timezone'))->format('Y-m-d') }}
            @else
                {{ now()->format('Y-m-d') }}
            @endif
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">Questions</h5></div>
    <div class="card-body">
        @if($readOnly)
            @include('partials.form-submission-field-answers', ['form' => $form, 'data' => $data])
        @else
            <form method="post" action="{{ route('volunteer.forms.fill.submit') }}" enctype="multipart/form-data" id="volunteerFormFill">
                @csrf
                @foreach($form->fields ?? [] as $field)
                    @if(empty($field['name'])) @continue @endif
                    @php
                        $name = $field['name'];
                        $key = 'field_'.$name;
                        $type = $field['type'] ?? 'text';
                        $val = $data[$name] ?? null;
                        $showIf = $field['show_if'] ?? null;
                        $parentKey = $showIf ? 'field_'.$showIf['field'] : null;
                        $parentVal = $showIf ? ($data[$showIf['field']] ?? null) : null;
                        $initiallyVisible = ! $showIf || $parentVal == ($showIf['value'] ?? null);
                    @endphp
                    <div class="mb-3 js-field-wrapper" @if($showIf) data-show-if-field="{{ $parentKey }}" data-show-if-value="{{ $showIf['value'] ?? '' }}" @endif @if(! $initiallyVisible) style="display: none;" @endif>
                        <label class="form-label" for="{{ $key }}">{{ $field['label'] ?? $name }} @if(!empty($field['required']))<span class="text-danger">*</span>@endif</label>
                        @if($type === 'textarea')
                            <textarea name="{{ $key }}" id="{{ $key }}" class="form-control @error($key) is-invalid @enderror" rows="3">{{ old($key, $val) }}</textarea>
                        @elseif($type === 'select')
                            <select name="{{ $key }}" id="{{ $key }}" class="form-select @error($key) is-invalid @enderror">
                                <option value="">—</option>
                                @foreach($field['options'] ?? [] as $opt)
                                    <option value="{{ $opt }}" @selected(old($key, $val) == $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        @elseif($type === 'checkbox')
                            <div class="form-check">
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input type="checkbox" name="{{ $key }}" value="1" class="form-check-input @error($key) is-invalid @enderror" id="{{ $key }}" @checked(old($key, (bool) $val))>
                                <label class="form-check-label" for="{{ $key }}">{{ __('Yes') }}</label>
                            </div>
                        @else
                            <input type="text" name="{{ $key }}" id="{{ $key }}" class="form-control @error($key) is-invalid @enderror" value="{{ old($key, $val) }}">
                        @endif
                        @error($key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endforeach

                @if($form->agreement_text)
                    <div class="mb-3 border rounded p-3 bg-body-secondary">
                        <div class="small" style="white-space: pre-wrap;">{{ $form->agreement_text }}</div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="agree" value="1" class="form-check-input @error('agree') is-invalid @enderror" id="agree" @checked(old('agree'))>
                        <label class="form-check-label" for="agree">{{ __('I have read and agree to the above.') }} <span class="text-danger">*</span></label>
                        @error('agree')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="signature">{{ __('Signature (image)') }} <span class="text-danger">*</span></label>
                        <input type="file" name="signature" id="signature" class="form-control @error('signature') is-invalid @enderror" accept="image/jpeg,image/png,image/gif,image/webp">
                        @error('signature')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <div class="form-text">{{ __('Upload a clear image of your signature.') }}</div>
                    </div>
                @endif

                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" name="submit_action" value="draft" class="btn btn-outline-primary">{{ __('Save draft') }}</button>
                    @if($form->agreement_text)
                        <button type="submit" name="submit_action" value="finalize" class="btn btn-primary">{{ __('Submit final') }}</button>
                    @else
                        <span class="text-muted small">{{ __('Agreement text must be configured by an administrator before final submission.') }}</span>
                    @endif
                </div>
            </form>
        @endif
    </div>
</div>

@unless($readOnly)
@push('styles')<style>.js-field-wrapper[hidden]{display:none!important;}</style>@endpush
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('volunteerFormFill');
    if (!form) return;

    const wrappers = form.querySelectorAll('.js-field-wrapper[data-show-if-field]');
    if (!wrappers.length) return;

    function apply() {
        wrappers.forEach(function (wrap) {
            const parentKey = wrap.getAttribute('data-show-if-field');
            const expected = wrap.getAttribute('data-show-if-value');
            const parent = form.querySelector('[name="' + parentKey + '"]');
            const actual = parent ? (parent.value || '') : '';
            const visible = actual === expected;
            wrap.style.display = visible ? '' : 'none';

            wrap.querySelectorAll('input, select, textarea').forEach(function (el) {
                el.disabled = !visible;
                if (!visible) {
                    if (el.type === 'checkbox' || el.type === 'radio') { el.checked = false; }
                    else if (el.tagName !== 'SELECT') { el.value = ''; }
                    else { el.selectedIndex = 0; }
                }
            });
        });
    }

    const parentNames = new Set();
    wrappers.forEach(function (w) { parentNames.add(w.getAttribute('data-show-if-field')); });
    parentNames.forEach(function (name) {
        const el = form.querySelector('[name="' + name + '"]');
        if (el) { el.addEventListener('change', apply); el.addEventListener('input', apply); }
    });
    apply();
});
</script>
@endunless

@if($readOnly && $submission->volunteer_signature_path)
<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">{{ __('Your signature') }}</h5></div>
    <div class="card-body">
        <img src="{{ \App\Support\PublicDiskUrl::make($submission->volunteer_signature_path) }}" alt="" class="img-fluid border rounded" style="max-height: 120px;">
    </div>
</div>
@endif
@endsection
