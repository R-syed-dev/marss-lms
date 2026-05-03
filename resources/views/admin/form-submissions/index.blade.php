@extends('layouts.admin')

@section('title', 'Form submissions')
@section('heading', 'Form submissions')
@section('breadcrumb')
<li class="breadcrumb-item active">Listing</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="form_id_filter" class="form-label">Form</label>
                <select id="form_id_filter" name="form_id" class="form-select">
                    <option value="">All</option>
                    @foreach($forms as $f)
                        <option value="{{ $f->id }}" @selected(request('form_id') == $f->id)>{{ $f->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="volunteer_filter" class="form-label">Volunteer</label>
                <input type="text" id="volunteer_filter" name="q" class="form-control" value="{{ request('q') }}" placeholder="Name or email">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.form-submissions.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    {{-- <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Submissions</h3>
        <a href="{{ route('admin.form-submissions.create') }}" class="btn btn-primary btn-sm">Add submission</a>
    </div> --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Volunteer</th>
                        <th>Form</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->user->name ?? '—' }}<br><small class="text-muted">{{ $s->user->email ?? '' }}</small></td>
                        <td>{{ $s->form->title ?? '—' }}</td>
                        <td>
                            @if($s->isSubmitted())
                                <span class="badge bg-success">Submitted</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $s->updated_at?->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.form-submissions.show', $s) }}" class="btn btn-sm btn-info">View</a>
                            {{-- <a href="{{ route('admin.form-submissions.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a> --}}
                            <form action="{{ route('admin.form-submissions.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this submission?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-muted text-center py-4">No submissions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $submissions->links() }}</div>
</div>
@endsection
