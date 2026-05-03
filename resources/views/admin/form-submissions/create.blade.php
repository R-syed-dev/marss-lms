@extends('layouts.admin')

@section('title', 'Add submission')
@section('heading', 'Add submission')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.form-submissions.index') }}">Listing</a></li>
<li class="breadcrumb-item active">Add</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">New submission</h3></div>
    <form action="{{ route('admin.form-submissions.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Form <span class="text-danger">*</span></label>
                <select name="form_id" class="form-select @error('form_id') is-invalid @enderror" required>
                    <option value="">—</option>
                    @foreach($forms as $f)
                        <option value="{{ $f->id }}" @selected(old('form_id') == $f->id)>{{ $f->title }}</option>
                    @endforeach
                </select>
                @error('form_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Volunteer <span class="text-danger">*</span></label>
                <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                    <option value="">—</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
                @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Data (JSON)</label>
                <textarea name="data_json" class="form-control font-monospace @error('data_json') is-invalid @enderror" rows="8" placeholder="{}">{{ old('data_json', '{}') }}</textarea>
                @error('data_json')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                    <option value="submitted" @selected(old('status') === 'submitted')>Submitted</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Submitted at</label>
                <input type="datetime-local" name="submitted_at" class="form-control" value="{{ old('submitted_at') }}">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{ route('admin.form-submissions.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
