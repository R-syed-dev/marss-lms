@extends('layouts.app')

@section('title', 'Marss Volunteer and Training – Empowering Volunteers Through Training and Community Impact')

@section('content')
{{-- Hero Section --}}
<section class="py-5 py-sm-5 py-lg-5" style="background: linear-gradient(to bottom right, #eff6ff, #ecfeff, #f0fdfa);">
    <div class="container px-4 px-sm-4 px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="mb-5">
                    <h1 class="display-5 fw-bold text-dark lh-sm mb-4">
                        Empowering Volunteers, Building Communities
                    </h1>
                    <p class="lead text-secondary mb-4" style="max-width: 36rem;">
                        Join our network and make a real difference.
                    </p>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ url('/register') }}" class="btn btn-volunteer-primary btn-lg">
                        Register as Volunteer
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="ms-2 d-inline-block align-middle"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ url('/login') }}" class="btn btn-outline-primary btn-lg border-volunteer-primary text-volunteer-primary">
                        Login
                    </a>
                </div>
            </div>
            <div class="col-lg-6 position-relative">
                <div class="rounded-3 overflow-hidden shadow">
                    <img
                        src="{{ asset('img/volunteer-hero-image.jpg') }}"
                        alt="Volunteers helping community"
                        class="img-fluid w-100"
                    />
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
