@extends('layouts.app')

@section('title', 'My Profile')
@section('content')
<div class="container py-5">
    <h1 class="h2 mb-4">Profile</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->volunteerProfile?->address) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $user->volunteerProfile?->date_of_birth?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Emergency Contact</label>
                        <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $user->volunteerProfile?->emergency_contact) }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Skills</label>
                        <textarea name="skills" class="form-control" rows="2">{{ old('skills', $user->volunteerProfile?->skills) }}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="3">{{ old('bio', $user->volunteerProfile?->bio) }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-volunteer-primary">Update Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
