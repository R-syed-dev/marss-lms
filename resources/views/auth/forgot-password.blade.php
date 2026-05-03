@extends('layouts.app')

@section('title', 'Forgot Password')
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
                        <h1 class="h2 fw-bold text-center text-dark mb-2">Forgot Password</h1>
                        <p class="text-center text-secondary mb-4">Enter your email and we'll send you a link to reset your password.</p>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error) {{ $error }} @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-volunteer-primary btn-lg w-100 mb-3">Send Password Reset Link</button>

                            <p class="text-center text-secondary small mb-0">
                                <a href="{{ route('login') }}" class="text-volunteer-primary text-decoration-none">Back to Login</a>
                            </p>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted small mt-3">The reset link will expire in 60 minutes.</p>
            </div>
        </div>
    </div>
</main>
@endsection
