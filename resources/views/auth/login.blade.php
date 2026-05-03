@extends('layouts.app')

@section('title', 'Login – Marss Volunteer and Training')

@section('content')
<main class="py-5 py-sm-5 py-lg-5" style="background: linear-gradient(to bottom right, #eff6ff, #ecfeff, #f0fdfa);">
    <div class="container px-4 px-sm-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                <div class="card border-2 shadow">
                    <div class="card-body p-4 p-sm-5">
                        <div class="text-center mb-4">
                            @include('partials.marss-logo', ['maxHeight' => 56, 'class' => 'd-block mx-auto'])
                        </div>
                        <h1 class="h2 fw-bold text-center text-dark mb-2">Welcome Back</h1>
                        <p class="text-center text-secondary mb-4">Sign in to access your volunteer dashboard</p>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Toggle password visibility">
                                        <span id="eyeIcon">Show</span>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-secondary small" for="remember">Remember me</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="small text-volunteer-primary text-decoration-none">Forgot password?</a>
                            </div>

                            <button type="submit" class="btn btn-volunteer-primary btn-lg w-100 mb-3">Login</button>

                            <div class="position-relative my-4">
                                <hr>
                                <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 small text-secondary">Or</span>
                            </div>

                            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-lg w-100 mb-3 d-inline-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                Back to Home
                            </a>

                            <p class="text-center text-secondary small mb-0">
                                Don't have an account? <a href="{{ route('register') }}" class="text-volunteer-primary text-decoration-none fw-medium">Create one now</a>
                            </p>
                        </form>
                    </div>
                </div>

                <!-- <p class="text-center text-secondary small mt-4">
                    Need help? Contact us at <a href="mailto:support@volunteerhub.org" class="text-volunteer-primary text-decoration-none">support@volunteerhub.org</a>
                </p> -->
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
(function () {
    var toggle = document.getElementById('togglePassword');
    var input = document.getElementById('password');
    var icon = document.getElementById('eyeIcon');
    if (toggle && input) {
        toggle.addEventListener('click', function () {
            var type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            icon.textContent = type === 'password' ? 'Show' : 'Hide';
        });
    }
})();
</script>
@endpush
@endsection
