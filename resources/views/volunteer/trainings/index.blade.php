@extends('layouts.volunteer')
@section('title', 'My Trainings')
@section('heading', 'My Trainings')
@section('breadcrumb')
<li class="breadcrumb-item active">Trainings</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

@if($availableTrainings->isNotEmpty())
<div class="card mb-4">
    <div class="card-header"><h5 class="card-title mb-0">Available trainings</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Training</th>
                        <th>Type</th>
                        <th>Starts</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($availableTrainings as $t)
                    @php
                        $typeLabel = match($t->type) {
                            'external_link' => 'External link',
                            'internal' => 'Internal',
                            'physical' => 'Physical',
                            default => $t->type,
                        };
                    @endphp
                    <tr>
                        <td>{{ $t->title }}</td>
                        <td><span class="badge bg-secondary">{{ $typeLabel }}</span></td>
                        <td>{{ $t->starts_at ? $t->starts_at->format('M j, Y g:i a') : '—' }}</td>
                        <td class="text-end">
                            <form action="{{ route('volunteer.trainings.enroll', $t) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">Apply / enroll</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">My trainings</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Training</th>
                        <th>Type</th>
                        <th>Due</th>
                        <th style="min-width: 140px;">Progress</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $a)
                    @php
                        $t = $a->training;
                        $typeLabel = match($t->type) {
                            'external_link' => 'External link',
                            'internal' => 'Internal',
                            'physical' => 'Physical',
                            default => $t->type,
                        };
                        $mods = $t->orderedModulesForStepProgress();
                        $total = $mods->count();
                        $moduleIds = $mods->pluck('id')->all();
                        $done = $total > 0
                            ? $a->progressRecords->filter(function ($p) use ($moduleIds) {
                                return in_array((int) $p->training_module_id, array_map('intval', $moduleIds), true)
                                    && ($p->completed_at !== null || (int) $p->progress_percent >= 100);
                            })->count()
                            : 0;
                        if ($total > 0 && $t->type === \App\Models\Training::TYPE_INTERNAL) {
                            $progressLabel = $done.' / '.$total.' steps';
                        } elseif ($a->isComplete()) {
                            $progressLabel = 'Completed';
                        } else {
                            $progressLabel = 'In progress';
                        }
                        $pct = $a->progressPercent();
                    @endphp
                    <tr>
                        <td>{{ $t->title }}</td>
                        <td><span class="badge bg-secondary">{{ $typeLabel }}</span></td>
                        <td>{{ $a->due_date ? $a->due_date->format('M j, Y') : '—' }}</td>
                        <td>
                            @if($a->isComplete())
                                <span class="badge bg-success">Done</span>
                            @else
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="progress flex-grow-1" style="min-width: 80px; height: 0.65rem;" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress">
                                        <div class="progress-bar" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="small text-muted text-nowrap">{{ $progressLabel }}</span>
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('volunteer.trainings.show', $a) }}" class="btn btn-sm btn-primary">Open</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted px-3 py-4">You are not enrolled in any trainings yet.@if($availableTrainings->isEmpty()) Check back when new trainings are published.@endif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
