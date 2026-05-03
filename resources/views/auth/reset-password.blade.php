@extends('layouts.app')

@section('title', 'Reset Password')
@section('content')
<main class="py-5" style="background: linear-gradient(to bottom right, #eff6ff, #ecfeff, #f0fdfa);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                <div class="card border-2 shadow">
                    <div class="card-body p-4 p-sm-5">
                        <div class="text-center mb-4">
                            @include('partials.marss-logo', ['maxHeight' => 56, 'class' => 'd-block mx-auto'])
                        </div>
                        <h1 class="h2 fw-bold text-center text-dark mb-2">Reset Password</h1>
                        <p class="text-center text-secondary mb-4">Enter your new password below.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error) {{ $error }} @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" class="needs-validation" novalidate>
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" placeholder="john@example.com" value="{{ old('email', $email ?? '') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="new-password" minlength="8">
                                <small class="text-muted">Minimum 8 characters.</small>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control form-control-lg" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" minlength="8">
                            </div>

                            <button type="submit" class="btn btn-volunteer-primary btn-lg w-100 mb-3">Reset Password</button>

                            <p class="text-center text-secondary small mb-0">
                                <a href="{{ route('login') }}" class="text-volunteer-primary text-decoration-none">Back to Login</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
