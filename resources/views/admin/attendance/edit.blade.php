@extends('layouts.admin')

@section('title', 'Attendance — '.$training->title)
@section('heading', 'Attendance')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}">Attendance</a></li>
<li class="breadcrumb-item active">{{ $training->title }}</li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title mb-1">{{ $training->title }}</h5>
        <p class="text-muted small mb-0">
            {{ $training->location }}
            @if($training->starts_at)
                · {{ $training->starts_at->format('M j, Y g:i A') }}
                @if($training->ends_at)
                    – {{ $training->ends_at->format('g:i A') }}
                @endif
            @endif
        </p>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title">Mark volunteers present</h3></div>
    <form action="{{ route('admin.attendance.update', $training) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <p class="text-muted">Volunteers you select are recorded as <strong>present</strong>. Anyone not selected is <strong>removed from this training</strong> and their attendance row cleared. You can add volunteers who were not previously on the roster by selecting them here—they will be assigned to the training.</p>
            <div class="mb-3">
                <label class="form-label">Present volunteers</label>
                <select name="present_volunteer_ids[]" id="present_volunteer_ids" class="form-select" multiple data-placeholder="Select everyone who attended">
                    @foreach($volunteers as $v)
                        <option value="{{ $v->id }}" {{ collect(old('present_volunteer_ids', $defaultPresent))->contains($v->id) ? 'selected' : '' }}>{{ $v->name }} ({{ $v->email }})</option>
                    @endforeach
                </select>
                @error('present_volunteer_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                @error('present_volunteer_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save attendance</button>
            <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.select2) {
        jQuery('#present_volunteer_ids').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: jQuery('#present_volunteer_ids').data('placeholder'),
            allowClear: true,
        });
    }
});
</script>
@endpush
