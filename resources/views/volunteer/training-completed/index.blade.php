@extends('layouts.volunteer')
@section('title', 'Training completed')
@section('heading', 'Training completed')
@section('breadcrumb')
<li class="breadcrumb-item active">Training completed</li>
@endsection

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">My completed trainings</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Training</th>
                        <th>Type</th>
                        <th>Completed</th>
                        <th>Uploaded certificate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                    @php
                        $training = $assignment->training;
                        $typeLabel = $training ? match ($training->type) {
                            \App\Models\Training::TYPE_INTERNAL => 'Internal',
                            \App\Models\Training::TYPE_EXTERNAL_LINK => 'External link',
                            \App\Models\Training::TYPE_PHYSICAL => 'Physical',
                            default => '—',
                        } : '—';
                        $isExternal = $training && $training->type === \App\Models\Training::TYPE_EXTERNAL_LINK;
                        $proofs = $assignment->certificates;
                        $pendingProof = $proofs->firstWhere('status', \App\Models\Certificate::STATUS_PENDING);
                        $proof = $pendingProof ?? $proofs->sortByDesc('created_at')->first();
                    @endphp
                    <tr>
                        <td>{{ $training?->title ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $typeLabel }}</span></td>
                        <td>{{ $assignment->completed_at?->format('M j, Y g:i a') }}</td>
                        <td>
                            @if($isExternal && $proof)
                                @php $docUrl = $proof->fileUrl(); @endphp
                                <div class="small">{{ $proof->title }}</div>
                                @if($docUrl !== '')
                                    <a href="{{ $docUrl }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">View file</a>
                                @endif
                                <div class="mt-1">
                                    @if($proof->status === \App\Models\Certificate::STATUS_PENDING)
                                        <span class="badge bg-warning">Pending review</span>
                                    @elseif($proof->status === \App\Models\Certificate::STATUS_APPROVED)
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </div>
                            @elseif($isExternal)
                                <span class="text-muted">None uploaded</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">You have not completed any trainings yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($assignments, 'links'))
        <div class="card-footer">{{ $assignments->links() }}</div>
    @endif
</div>
@endsection
