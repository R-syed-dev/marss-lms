@extends('layouts.app')

@section('title', 'Create Account – Marss Volunteer and Training')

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
                        <h1 class="h2 fw-bold text-center text-dark mb-2">Create Your Account</h1>
                        <p class="text-center text-secondary mb-4">Join our volunteer community and start making a difference</p>

                        <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" placeholder="John Doe" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" placeholder="john@example.com" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-lg @error('mobile') is-invalid @enderror" id="mobile" name="mobile" placeholder="+1 (234) 567-890" value="{{ old('mobile') }}" required autocomplete="tel">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="new-password" minlength="8">
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Toggle password visibility">
                                        <span id="eyeIcon">Show</span>
                                    </button>
                                </div>
                                <div class="form-text">At least 8 characters.</div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword" aria-label="Toggle confirm password visibility">
                                        <span id="eyeIconConfirm">Show</span>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-volunteer-primary btn-lg w-100 mb-3">Create Account</button>

                            <p class="text-center text-secondary small mb-0">
                                Already have an account? <a href="{{ route('login') }}" class="text-volunteer-primary text-decoration-none fw-medium">Login</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
(function () {
    function setupToggle(btnId, inputId, iconId) {
        var btn = document.getElementById(btnId);
        var input = document.getElementById(inputId);
        var icon = document.getElementById(iconId);
        if (btn && input) {
            btn.addEventListener('click', function () {
                var type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                if (icon) icon.textContent = type === 'password' ? 'Show' : 'Hide';
            });
        }
    }
    setupToggle('togglePassword', 'password', 'eyeIcon');
    setupToggle('toggleConfirmPassword', 'password_confirmation', 'eyeIconConfirm');
})();
</script>
@endpush
@endsection
