@extends('layouts.admin')

@section('title', 'Trainings')
@section('heading', 'Trainings')
@section('breadcrumb')
<li class="breadcrumb-item active">Trainings</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Trainings</h3>
        <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary btn-sm float-end">Add Training</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead><tr><th>#</th><th>Title</th><th>Type</th><th>Session</th><th>Document</th><th>Assigned</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($trainings as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->title }}</td>
                    <td>{{ match ($t->type) {
                        \App\Models\Training::TYPE_INTERNAL => 'Internal',
                        \App\Models\Training::TYPE_EXTERNAL_LINK => 'External link',
                        \App\Models\Training::TYPE_PHYSICAL => 'Physical',
                        default => $t->type,
                    } }}</td>
                    <td>
                        @if($t->type === \App\Models\Training::TYPE_PHYSICAL)
                            {{ $t->location ?? '—' }}
                        @endif
                        @if($t->starts_at || $t->ends_at)
                            @if($t->type === \App\Models\Training::TYPE_PHYSICAL)<br>@endif
                            <small class="text-muted">
                                @if($t->starts_at){{ $t->starts_at->format('M j, Y g:i A') }}@else—@endif
                                @if($t->ends_at) – {{ $t->ends_at->format('M j, Y g:i A') }}@endif
                            </small>
                        @elseif($t->type !== \App\Models\Training::TYPE_PHYSICAL)
                            —
                        @endif
                    </td>
                    <td>
                        @if($t->hasDocument())
                            <a href="{{ $t->documentUrl() }}" target="_blank" rel="noopener" class="small">{{ \Illuminate\Support\Str::limit($t->document_original_name ?? 'File', 24) }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $t->assignments_count }}</td>
                    <td>@if($t->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.trainings.edit', $t) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('admin.trainings.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $trainings->links() }}</div>
</div>
@endsection
