@extends('layouts.admin')

@section('title', 'Create Form')
@section('heading', 'Create Form')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.forms.index') }}">Forms</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">New Form</h3></div>
    <form action="{{ route('admin.forms.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Agreement text</label>
                <textarea name="agreement_text" class="form-control" rows="6" placeholder="Text shown before the volunteer signs and submits.">{{ old('agreement_text') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Fields (JSON array)</label>
                <textarea name="fields_json" class="form-control font-monospace" rows="12" placeholder='[{"name":"example","label":"Example","type":"text","required":true}]'>{{ old('fields_json', '[]') }}</textarea>
                @error('fields_json')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
