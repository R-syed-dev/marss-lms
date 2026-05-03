@extends('layouts.volunteer')
@section('title', 'Forms')
@section('heading', 'Forms')
@section('breadcrumb')
<li class="breadcrumb-item active">Form</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <p class="text-muted mb-0">{{ __('There is no active form available at the moment. Please check back later or contact an administrator.') }}</p>
    </div>
</div>
@endsection
