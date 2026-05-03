@extends('layouts.volunteer')
@section('title', $title)
@section('heading', $title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('volunteer.forms.volunteer-registration') }}">{{ __('Volunteer registration') }}</a></li>
<li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($title, 40) }}</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

@if($description)
<div class="card mb-3">
    <div class="card-body">
        <p class="mb-0 small text-secondary" style="white-space: pre-wrap;">{{ $description }}</p>
    </div>
</div>
@endif

<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">Your details</h5></div>
    <div class="card-body row">
        <div class="col-md-6 mb-2"><strong>Name</strong><br>{{ auth()->user()->name }}</div>
        <div class="col-md-6 mb-2"><strong>Date</strong><br>
            @if($application->isSubmitted() && $application->submitted_at)
                {{ $application->submitted_at->timezone(config('app.timezone'))->format('Y-m-d') }}
            @else
                {{ now()->format('Y-m-d') }}
            @endif
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">Application</h5></div>
    <div class="card-body">
        @if($readOnly)
            @foreach($fields as $field)
                @if(empty($field['name'])) @continue @endif
                @php
                    $name = $field['name'];
                    $val = $data[$name] ?? null;
                    $showIf = $field['show_if'] ?? null;
                    if ($showIf) {
                        $parentVal = $data[$showIf['field']] ?? null;
                        if ($parentVal != ($showIf['value'] ?? null)) {
                            continue;
                        }
                    }
                @endphp
                <div class="mb-3">
                    <div class="text-muted small">{{ $field['label'] ?? $name }}</div>
                    <div>
                        @if(($field['type'] ?? '') === 'checkbox')
                            {{ $val ? __('Yes') : __('No') }}
                        @else
                            {{ is_scalar($val) || $val === null ? ($val ?? '—') : json_encode($val) }}
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <form method="post" action="{{ route('volunteer.forms.volunteer-registration.submit') }}" enctype="multipart/form-data" id="volunteerRegistrationForm">
                @csrf
                @foreach($fields as $field)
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

                <div class="mb-3">
                    <label class="form-label" for="signature">{{ __('Signature (image)') }} <span class="text-danger">*</span></label>
                    <input type="file" name="signature" id="signature" class="form-control @error('signature') is-invalid @enderror" accept="image/jpeg,image/png,image/gif,image/webp">
                    @error('signature')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">{{ __('Upload a clear image of your signature. Required when submitting final.') }}</div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" name="submit_action" value="draft" class="btn btn-outline-primary">{{ __('Save draft') }}</button>
                    <button type="submit" name="submit_action" value="finalize" class="btn btn-primary">{{ __('Submit final') }}</button>
                </div>
            </form>
        @endif
    </div>
</div>

@unless($readOnly)
@push('styles')<style>.js-field-wrapper[hidden]{display:none!important;}</style>@endpush
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('volunteerRegistrationForm');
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

@if($readOnly && $application->volunteer_signature_path)
<div class="card mb-3">
    <div class="card-header"><h5 class="card-title mb-0">{{ __('Your signature') }}</h5></div>
    <div class="card-body">
        <img src="{{ \App\Support\PublicDiskUrl::make($application->volunteer_signature_path) }}" alt="" class="img-fluid border rounded" style="max-height: 120px;">
    </div>
</div>
@endif
@endsection
