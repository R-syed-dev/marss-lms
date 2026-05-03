@php $profilePrefix = auth()->user()->hasRole('Admin') ? 'admin' : 'volunteer'; @endphp
@extends($profilePrefix === 'admin' ? 'layouts.admin' : 'layouts.volunteer')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="card">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                @php $avatar = $user->volunteerProfile?->avatar; @endphp
                @if($avatar)
                    <img src="{{ asset('storage/' . $avatar) }}" alt="Profile" class="rounded-circle shadow" width="120" height="120" style="object-fit: cover;">
                @else
                    <span class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold shadow" style="width: 120px; height: 120px; font-size: 2.5rem;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="col">
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->email }}</p>
                @if($user->mobile)
                    <p class="text-muted mb-0">Phone: {{ $user->mobile }}</p>
                @endif
                <a href="{{ route($profilePrefix . '.profile.edit') }}" class="btn btn-primary mt-3">Update Profile</a>
            </div>
        </div>
    </div>
</div>
@endsection
