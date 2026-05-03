@extends('layouts.admin')

@section('title', 'Edit Role')
@section('heading', 'Edit Role')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Role</h3></div>
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Permissions</label>
                <div class="row">@foreach($permissions as $p)<div class="col-md-4"><div class="form-check"><input type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm{{ $p->id }}" class="form-check-input" {{ $role->hasPermissionTo($p->name) ? 'checked' : '' }}><label class="form-check-label" for="perm{{ $p->id }}">{{ $p->name }}</label></div></div>@endforeach</div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update Role</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
