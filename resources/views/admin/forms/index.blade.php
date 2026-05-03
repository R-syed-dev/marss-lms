@extends('layouts.admin')

@section('title', 'Forms')
@section('heading', 'Forms')
@section('breadcrumb')
<li class="breadcrumb-item active">Forms</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Forms</h3>
        <a href="{{ route('admin.forms.create') }}" class="btn btn-primary btn-sm float-end">Add Form</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead><tr><th>#</th><th>Title</th><th>Submissions</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($forms as $f)
                <tr>
                    <td>{{ $f->id }}</td>
                    <td>{{ $f->title }}</td>
                    <td>{{ $f->submissions_count }}</td>
                    <td>@if($f->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.forms.edit', $f) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('admin.forms.destroy', $f) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $forms->links() }}</div>
</div>
@endsection
