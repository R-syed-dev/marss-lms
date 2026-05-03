@extends('layouts.admin')

@section('title', 'Submission #'.$formSubmission->id)
@section('heading', 'Submission #'.$formSubmission->id)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.form-submissions.index') }}">Listing</a></li>
<li class="breadcrumb-item active">#{{ $formSubmission->id }}</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Details</h3>
        <div>
            {{-- <a href="{{ route('admin.form-submissions.edit', $formSubmission) }}" class="btn btn-sm btn-warning">Edit</a> --}}
            <form action="{{ route('admin.form-submissions.destroy', $formSubmission) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
        </div>
    </div>
    <div class="card-body">
        <p><strong>Volunteer:</strong> {{ $formSubmission->user->name ?? '—' }} ({{ $formSubmission->user->email ?? '' }})</p>
        <p><strong>Form:</strong> {{ $formSubmission->form->title ?? '—' }}</p>
        <p><strong>Status:</strong>
            @if($formSubmission->isSubmitted())
                <span class="badge bg-success">Submitted</span>
            @else
                <span class="badge bg-secondary">Draft</span>
            @endif
        </p>
        <p><strong>Submitted at:</strong> {{ $formSubmission->submitted_at?->format('Y-m-d H:i') ?? '—' }}</p>
    </div>
</div>

@php
    $submissionData = $formSubmission->data ?? [];
    $definedFieldNames = [];
    foreach ($formSubmission->form->fields ?? [] as $f) {
        if (! empty($f['name'])) {
            $definedFieldNames[] = (string) $f['name'];
        }
    }
    $leftoverData = array_diff_key($submissionData, array_flip($definedFieldNames));
@endphp
<div class="card mb-3">
    <div class="card-header"><h3 class="card-title mb-0">Answers</h3></div>
    <div class="card-body">
        @include('partials.form-submission-field-answers', ['form' => $formSubmission->form, 'data' => $submissionData])
        @if(! empty($leftoverData))
            <hr class="my-4">
            <h4 class="h6 text-muted mb-3">Other data</h4>
            <pre class="bg-body-secondary p-3 rounded small mb-0" style="white-space: pre-wrap;">{{ json_encode($leftoverData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-3">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title mb-0">Volunteer signature</h3></div>
            <div class="card-body">
                @if($formSubmission->volunteer_signature_path)
                    <img src="{{ \App\Support\PublicDiskUrl::make($formSubmission->volunteer_signature_path) }}" alt="" class="img-fluid border rounded" style="max-height: 160px;">
                @else
                    <p class="text-muted mb-0">None</p>
                @endif
            </div>
        </div>
    </div>
    {{-- <div class="col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><h3 class="card-title mb-0">Admin signature</h3></div>
            <div class="card-body">
                @if($formSubmission->admin_signature_path)
                    <img src="{{ \App\Support\PublicDiskUrl::make($formSubmission->admin_signature_path) }}" alt="" class="img-fluid border rounded" style="max-height: 160px;">
                @else
                    <p class="text-muted mb-0">None</p>
                @endif
                <form action="{{ route('admin.form-submissions.admin-signature', $formSubmission) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Upload / replace</label>
                        <input type="file" name="admin_signature" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Save admin signature</button>
                </form>
            </div>
        </div>
    </div> --}}
</div>
@endsection
