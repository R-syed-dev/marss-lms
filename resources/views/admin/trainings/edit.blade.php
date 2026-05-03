@extends('layouts.admin')

@section('title', 'Edit Training')
@section('heading', 'Edit Training')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.trainings.index') }}">Trainings</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
@php
    $oldVolunteerIds = old('volunteer_ids', $training->users->pluck('id')->all());
@endphp
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Training</h3></div>
    <form action="{{ route('admin.trainings.update', $training) }}" method="POST" id="training-form" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @php
            $typeValue = old('type', $training->type);
        @endphp
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $training->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $training->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">General document <span class="text-muted fw-normal">(optional)</span></label>
                @if($training->hasDocument())
                    <div class="mb-2 small">
                        <span class="text-muted">Current:</span>
                        <a href="{{ $training->documentUrl() }}" target="_blank" rel="noopener">{{ $training->document_original_name ?? basename($training->document_path) }}</a>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="remove_document" value="1" class="form-check-input" id="remove_document" {{ old('remove_document') ? 'checked' : '' }}>
                        <label class="form-check-label text-danger" for="remove_document">Remove current document</label>
                    </div>
                @endif
                <input type="file" name="document" class="form-control @error('document') is-invalid @enderror" accept=".pdf,.doc,.docx,.ppt,.pptx,.odp,.ods,.odt,.xls,.xlsx,.zip,.txt,.jpeg,.jpg,.png,.gif,.webp">
                @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Upload a new file to replace the current one. PDF, Office, images, or ZIP. Max 20&nbsp;MB.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Type <span class="text-danger">*</span></label>
                <select name="type" id="training-type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="external_link" {{ old('type', $training->type) == 'external_link' ? 'selected' : '' }}>External Link</option>
                    <option value="internal" {{ old('type', $training->type) == \App\Models\Training::TYPE_INTERNAL ? 'selected' : '' }}>Internal</option><!-- here in this type video/pdf/ppt all are options are there -->
                    <option value="physical" {{ old('type', $training->type) == 'physical' ? 'selected' : '' }}>Physical</option>
                </select>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3" id="external-url-block">
                <label class="form-label">External URL</label>
                <input type="url" name="external_url" class="form-control @error('external_url') is-invalid @enderror" value="{{ old('external_url', $training->external_url) }}">
                @error('external_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div id="internal-sessions-block" class="border rounded p-3 mb-3 bg-body-secondary @if($typeValue !== \App\Models\Training::TYPE_INTERNAL) d-none @endif">
                <h6 class="text-muted mb-3">Internal sessions</h6>
                <p class="small text-muted mb-3">Each session can include notes, video files, presentations (PPT/PPTX), PDFs, and YouTube links (one URL per line).</p>
                <div id="internal-sessions-container">
                    @if($typeValue === \App\Models\Training::TYPE_INTERNAL)
                        @if(is_array(old('sessions')))
                            @foreach(old('sessions') as $index => $row)
                                @php
                                    $sessionRow = ! empty($row['id']) ? $training->sessions->firstWhere('id', (int) $row['id']) : null;
                                @endphp
                                @include('admin.trainings.partials.internal-session-row', ['index' => $index, 'session' => $sessionRow])
                            @endforeach
                        @elseif($training->type === \App\Models\Training::TYPE_INTERNAL)
                            @forelse($training->sessions as $index => $session)
                                @include('admin.trainings.partials.internal-session-row', ['index' => $index, 'session' => $session])
                            @empty
                                @include('admin.trainings.partials.internal-session-row', ['index' => 0, 'session' => null])
                            @endforelse
                        @else
                            @include('admin.trainings.partials.internal-session-row', ['index' => 0, 'session' => null])
                        @endif
                    @endif
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm mt-1" id="add-internal-session-btn">Add session</button>
                @include('admin.trainings.partials.internal-session-prototype')
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Start date <span class="text-danger physical-start-required {{ old('type', $training->type) === 'physical' ? '' : 'd-none' }}">*</span></label>
                    <input type="datetime-local" name="starts_at" class="form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at', $training->starts_at?->format('Y-m-d\TH:i')) }}">
                    @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Optional for online trainings; required for physical sessions.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End date</label>
                    <input type="datetime-local" name="ends_at" class="form-control @error('ends_at') is-invalid @enderror" value="{{ old('ends_at', $training->ends_at?->format('Y-m-d\TH:i')) }}">
                    @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div id="physical-fields" class="border rounded p-3 mb-3 bg-body-secondary d-none">
                <h6 class="text-muted mb-3">Physical session</h6>
                <div class="mb-3">
                    <label class="form-label">Location <span class="text-danger">*</span></label>
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $training->location) }}">
                    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-0">
                    <label class="form-label">Volunteers (attendance roster)</label>
                    <select name="volunteer_ids[]" id="volunteer_ids" class="form-select select2-volunteers" multiple data-placeholder="Select volunteers">
                        @foreach($volunteers as $v)
                            <option value="{{ $v->id }}" {{ collect($oldVolunteerIds)->contains($v->id) ? 'selected' : '' }}>{{ $v->name }} ({{ $v->email }})</option>
                        @endforeach
                    </select>
                    @error('volunteer_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    @error('volunteer_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $training->is_active) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.trainings.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    const typeEl = document.getElementById('training-type');
    const physicalEl = document.getElementById('physical-fields');
    const externalBlock = document.getElementById('external-url-block');
    const internalSessionsBlock = document.getElementById('internal-sessions-block');

    function reindexSessions(containerId) {
        var c = document.getElementById(containerId);
        if (!c) return;
        c.querySelectorAll('[data-session-row]').forEach(function (row, i) {
            row.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(/^sessions\[[^\]]+\]/, 'sessions[' + i + ']');
                el.removeAttribute('disabled');
            });
            var title = row.querySelector('input[name$="[title]"]');
            if (title) {
                title.setAttribute('required', 'required');
            }
        });
    }

    function ensureSessionRow(containerId, prototypeSelector) {
        var c = document.getElementById(containerId);
        var proto = document.querySelector(prototypeSelector);
        if (!c || !proto || c.querySelectorAll('[data-session-row]').length > 0) return;
        var wrap = document.createElement('div');
        wrap.innerHTML = proto.outerHTML.trim();
        c.appendChild(wrap.firstChild);
    }

    function setInputsDisabled(containerId, disabled) {
        var c = document.getElementById(containerId);
        if (!c) return;
        c.querySelectorAll('[name]').forEach(function (el) {
            if (disabled) {
                el.setAttribute('disabled', 'disabled');
            } else {
                el.removeAttribute('disabled');
            }
        });
    }

    function togglePhysical() {
        const isPhysical = typeEl.value === 'physical';
        const isInternal = typeEl.value === 'internal';
        physicalEl.classList.toggle('d-none', !isPhysical);
        externalBlock.classList.toggle('d-none', isPhysical || isInternal);
        if (internalSessionsBlock) {
            internalSessionsBlock.classList.toggle('d-none', !isInternal);
            if (isInternal) {
                ensureSessionRow('internal-sessions-container', '#internal-session-prototype .session-row');
                setInputsDisabled('internal-sessions-container', false);
                reindexSessions('internal-sessions-container');
            } else {
                setInputsDisabled('internal-sessions-container', true);
            }
        }
        document.querySelectorAll('.physical-start-required').forEach(function (el) {
            el.classList.toggle('d-none', !isPhysical);
        });
    }

    typeEl.addEventListener('change', togglePhysical);
    document.addEventListener('DOMContentLoaded', function () {
        togglePhysical();
        var addInternalBtn = document.getElementById('add-internal-session-btn');
        if (addInternalBtn) {
            addInternalBtn.addEventListener('click', function () {
                var proto = document.querySelector('#internal-session-prototype .session-row');
                if (!proto) return;
                var wrap = document.createElement('div');
                wrap.innerHTML = proto.outerHTML.trim();
                document.getElementById('internal-sessions-container').appendChild(wrap.firstChild);
                reindexSessions('internal-sessions-container');
            });
        }
        var internalSess = document.getElementById('internal-sessions-container');
        if (internalSess) {
            internalSess.addEventListener('click', function (e) {
                if (!e.target.classList.contains('js-remove-internal-session')) return;
                var row = e.target.closest('[data-session-row]');
                if (!row || internalSess.querySelectorAll('[data-session-row]').length <= 1) {
                    window.alert('At least one session is required for internal trainings.');
                    return;
                }
                row.remove();
                reindexSessions('internal-sessions-container');
            });
        }
        if (window.jQuery && jQuery.fn.select2) {
            jQuery('#volunteer_ids').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: jQuery('#volunteer_ids').data('placeholder'),
                allowClear: true,
            });
        }
    });
})();
</script>
@endpush
