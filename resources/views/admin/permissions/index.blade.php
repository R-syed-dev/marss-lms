@extends('layouts.admin')

@section('title', 'Permissions')
@section('heading', 'Permissions')
@section('breadcrumb')
<li class="breadcrumb-item active">Permissions</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Permissions</h3>
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary btn-sm float-end">Add Permission</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead><tr><th>#</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($permissions as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>
                        <a href="{{ route('admin.permissions.edit', $p) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('admin.permissions.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $permissions->links() }}</div>
</div>
@endsection
