@extends('layouts.volunteer')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php $u = auth()->user(); $avatar = $u->volunteerProfile?->avatar; @endphp
<div class="row">
    <div class="col-md-4">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>{{ $assignedTrainings->count() }}</h3>
                <p>Assigned Trainings</p>
            </div>
            <a href="{{ route('volunteer.trainings.index') }}" class="small-box-footer link-light link-underline-opacity-0">View <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>{{ $pendingTrainings->count() }}</h3>
                <p>Pending Trainings</p>
            </div>
            <a href="{{ route('volunteer.trainings.index') }}" class="small-box-footer link-dark link-underline-opacity-0">View <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>{{ $completedTrainings->count() }}</h3>
                <p>Completed Trainings</p>
            </div>
            <a href="{{ route('volunteer.trainings.index') }}" class="small-box-footer link-light link-underline-opacity-0">View <i class="bi bi-link-45deg"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">My Trainings</h3></div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($assignedTrainings as $a)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $a->training->title }}</span>
                        <span class="d-flex align-items-center gap-2">
                            @if($a->isComplete())
                                <span class="badge bg-success">Done</span>
                            @endif
                            <a href="{{ route('volunteer.trainings.show', $a) }}" class="btn btn-sm btn-outline-primary">Open</a>
                        </span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No trainings assigned yet.</li>
                    @endforelse
                </ul>
            </div>
            <div class="card-footer">
                <a href="{{ route('volunteer.trainings.index') }}" class="btn btn-primary btn-sm">View all</a>
            </div>
        </div>
    </div>
</div>
@endsection
