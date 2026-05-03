@extends('layouts.admin')

@section('title', 'Roles')
@section('heading', 'Roles')
@section('breadcrumb')
<li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Roles</h3>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm float-end">Add Role</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead><tr><th>#</th><th>Name</th><th>Permissions</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($roles as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->permissions->pluck('name')->join(', ') ?: '—' }}</td>
                    <td>
                        <a href="{{ route('admin.roles.edit', $r) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('admin.roles.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this role?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
