@extends('layouts.admin')

@section('title', 'Attendance')
@section('heading', 'Attendance')
@section('breadcrumb')
<li class="breadcrumb-item active">Attendance</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
<div class="card">
    <div class="card-header"><h3 class="card-title">Physical trainings</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>#</th><th>Title</th><th>Location</th><th>Starts</th><th>Assigned</th><th>Attendance records</th><th></th></tr></thead>
            <tbody>
                @forelse($trainings as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->title }}</td>
                    <td>{{ $t->location ?? '—' }}</td>
                    <td>{{ $t->starts_at?->format('M j, Y g:i A') ?? '—' }}</td>
                    <td>{{ $t->assignments_count }}</td>
                    <td>{{ $t->attendances_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.attendance.edit', $t) }}" class="btn btn-sm btn-primary">Take attendance</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No physical trainings yet. Create one under Trainings with type Physical.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $trainings->links() }}</div>
</div>
@endsection
