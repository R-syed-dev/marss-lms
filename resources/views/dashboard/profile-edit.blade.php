@php $profilePrefix = auth()->user()->hasRole('Admin') ? 'admin' : 'volunteer'; @endphp
@extends($profilePrefix === 'admin' ? 'layouts.admin' : 'layouts.volunteer')

@section('title', 'Update Profile')
@section('heading', 'Update Profile')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="card">
    <div class="card-body">
        <form action="{{ route($profilePrefix . '.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone (optional)</label>
                    <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" placeholder="e.g. 03001234567">
                    @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Profile Picture</label>
                    @php $avatar = $user->volunteerProfile?->avatar; @endphp
                    @if($avatar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $avatar) }}" alt="Current" class="rounded" width="80" height="80" style="object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/gif">
                    <small class="text-muted">Max 2MB. Allowed: JPEG, PNG, JPG, GIF.</small>
                    @error('profile_picture')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
            <button type="submit" class="btn btn-primary">Update Profile</button>
            <a href="{{ route($profilePrefix . '.profile') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
