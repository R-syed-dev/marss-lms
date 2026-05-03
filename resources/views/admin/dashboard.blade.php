@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>{{ $totalVolunteers }}</h3>
                <p>Total Volunteers</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="small-box-footer link-light link-underline-opacity-0">More info <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>{{ $totalTrainings }}</h3>
                <p>Total Trainings</p>
            </div>
            <a href="{{ route('admin.trainings.index') }}" class="small-box-footer link-light link-underline-opacity-0">More info <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>{{ $pendingCertificates }}</h3>
                <p>Pending Certificates</p>
            </div>
            <a href="{{ route('admin.training-completed.index') }}" class="small-box-footer link-dark link-underline-opacity-0">More info <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3>{{ $recentRegistrations->count() }}</h3>
                <p>Recent Registrations</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="small-box-footer link-light link-underline-opacity-0">More info <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Recent Registrations</h3></div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover">
                    <thead><tr><th>Name</th><th>Email</th><th>Registered</th></tr></thead>
                    <tbody>
                        @forelse($recentRegistrations as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">No recent registrations.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
