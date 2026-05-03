@extends('layouts.app')

@section('title', 'Verify Your Email – Marss Volunteer and Training')

@section('content')
<main class="py-5 py-sm-5 py-lg-5" style="background: linear-gradient(to bottom right, #eff6ff, #ecfeff, #f0fdfa);">
    <div class="container px-4 px-sm-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                <div class="card border-2 shadow">
                    <div class="card-body p-4 p-sm-5 text-center">
                        <div class="mb-4">
                            @include('partials.marss-logo', ['maxHeight' => 56, 'class' => 'd-block mx-auto'])
                        </div>
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="var(--volunteer-primary)" class="bi bi-envelope-check" viewBox="0 0 16 16">
                                <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2H2Zm3.708 6.208L1 11.105V5.383l4.708 2.825ZM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2-7-4.2Z"/>
                                <path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Zm-1.993-1.679a.5.5 0 0 0-.686.172l-1.17 1.95-.547-.547a.5.5 0 0 0-.708.708l.774.773a.75.75 0 0 0 1.174-.25l1.25-2.5a.5.5 0 0 0-.172-.686Z"/>
                            </svg>
                        </div>
                        <h1 class="h2 fw-bold text-dark mb-3">Verify Your Email</h1>

                        @if (!empty($message))
                            <p class="text-secondary mb-4">{{ $message }}</p>
                        @else
                            <p class="text-secondary mb-4">A verification link has been sent to your email.</p>
                        @endif

                        <p class="text-secondary small mb-4">
                            Check your inbox and click the verification link to activate your account. You can then sign in.
                        </p>

                        <a href="{{ route('login') }}" class="btn btn-volunteer-primary btn-lg w-100 mb-3">Go to Login</a>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-lg w-100">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
