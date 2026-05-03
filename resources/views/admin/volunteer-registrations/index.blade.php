@extends('layouts.admin')

@section('title', 'Volunteer registrations')
@section('heading', 'Volunteer registrations')
@section('breadcrumb')
<li class="breadcrumb-item active">Registrations</li>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="volunteer_filter" class="form-label">Volunteer</label>
                <input type="text" id="volunteer_filter" name="q" class="form-control" value="{{ request('q') }}" placeholder="Name or email">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.volunteer-registrations.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Volunteer</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                    <tr>
                        <td>{{ $application->id }}</td>
                        <td>{{ $application->user->name ?? '—' }}<br><small class="text-muted">{{ $application->user->email ?? '' }}</small></td>
                        <td>{{ $application->submitted_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        <td>
                            <a href="{{ route('admin.volunteer-registrations.show', $application) }}" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted text-center py-4">No submitted registrations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($applications->hasPages())
    <div class="card-footer">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
