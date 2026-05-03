@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        @include('partials.marss-logo', ['maxHeight' => 48, 'class' => 'd-block mx-auto'])
                    </div>
                    <h1 class="h4 mb-3">Forgot Password</h1>
                    <p class="text-muted">Password reset functionality can be implemented with Laravel's built-in password reset (notification + reset form).</p>
                    <a href="{{ route('login') }}" class="btn btn-volunteer-primary">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
