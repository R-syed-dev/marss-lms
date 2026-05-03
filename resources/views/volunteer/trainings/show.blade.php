@extends('layouts.volunteer')
@section('title', $training->title)
@section('heading', $training->title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('volunteer.trainings.index') }}">Trainings</a></li>
<li class="breadcrumb-item active">Training</li>
@endsection

@php
    $youtubeEmbed = function (?string $url): ?string {
        if (!$url) return null;
        if (preg_match('/youtube\\.com\\/watch\\?v=([^&]+)/', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        if (preg_match('/youtu\\.be\\/([^?]+)/', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        if (str_contains($url, 'youtube.com/embed/')) {
            return $url;
        }
        return null;
    };
@endphp

@section('content')
@if(session('success'))<div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

@if($assignment->isComplete())
<div class="alert alert-success">You have completed this training. You can review materials below or see all completed trainings under <a href="{{ route('volunteer.training-completed.index') }}">Training completed</a>.</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <p class="mb-1 text-muted small">Type: <strong>{{ $training->type === \App\Models\Training::TYPE_INTERNAL ? 'Internal' : str_replace('_', ' ', $training->type) }}</strong></p>
        @if($training->description)
            <p class="mb-0">{{ $training->description }}</p>
        @endif
    </div>
</div>

@if(!$training->learningContentAvailable() && $training->starts_at && !$assignment->isComplete())
<div class="alert alert-info">Learning materials and activities for this training open on <strong>{{ $training->starts_at->format('M j, Y g:i a') }}</strong>.</div>
@endif

@php $canAccessLearning = $training->learningContentAvailable() || $assignment->isComplete(); @endphp

@if($training->type === \App\Models\Training::TYPE_INTERNAL && $canAccessLearning)
    @if($orderedModules->isEmpty())
        <div class="alert alert-warning">This training has no session steps yet. Please check back later.</div>
    @else
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h6 class="mb-0">Steps</h6></div>
                    <ol class="list-group list-group-flush list-group-numbered small">
                        @foreach($orderedModules as $idx => $m)
                        @php
                            $pr = $progressByModuleId->get($m->id);
                            $done = $pr && ($pr->completed_at !== null || (int)$pr->progress_percent >= 100);
                            $unlocked = (int)$idx <= (int)$currentIdx;
                            $isSelected = (int)$idx === (int)$selectedIdx;
                            $isCurrent = (int)$idx === (int)$currentIdx;
                            $stepUrl = route('volunteer.trainings.show', [$assignment, 'module' => $m->id]);
                        @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-start position-relative @if($isSelected) list-group-item-primary @elseif($isCurrent) list-group-item-info @elseif(!$unlocked) opacity-50 @endif">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">Step {{ $idx + 1 }}</div>
                                {{ $m->title }}
                                <div class="text-muted">{{ $m->type }}</div>
                                @if($isCurrent && !$assignment->isComplete())
                                    <span class="badge bg-primary mt-1">Current</span>
                                @elseif($unlocked && $isSelected && (int)$selectedIdx < (int)$currentIdx)
                                    <span class="badge bg-secondary mt-1">Review</span>
                                @endif
                            </div>
                            @if($done)<span class="badge bg-success rounded-pill z-1">Done</span>@endif
                            @if($unlocked)
                                <a href="{{ $stepUrl }}" class="stretched-link" aria-label="Open step {{ $idx + 1 }}: {{ $m->title }}"><span class="visually-hidden">Open</span></a>
                            @endif
                        </li>
                        @endforeach
                    </ol>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0">Step {{ $selectedIdx + 1 }} of {{ $orderedModules->count() }}</h5>
                        <span class="text-muted small">{{ $selectedModule->title }}</span>
                    </div>
                    <div class="card-body">
                        @php
                            $pr = $progressByModuleId->get($selectedModule->id);
                            $stepDone = $pr && ($pr->completed_at !== null || (int)$pr->progress_percent >= 100);
                        @endphp

                        @if((int)$selectedIdx < (int)$currentIdx && !$assignment->isComplete())
                            <p class="small text-muted mb-3">You are reviewing an earlier step. <a href="{{ route('volunteer.trainings.show', [$assignment, 'module' => $orderedModules->get($currentIdx)->id]) }}">Go to current step</a>.</p>
                        @endif

                        @if($selectedModule->type === \App\Models\TrainingModule::TYPE_VIDEO && $selectedModule->fileUrl())
                            <video class="w-100 rounded" controls src="{{ $selectedModule->fileUrl() }}"></video>
                        @elseif($selectedModule->type === \App\Models\TrainingModule::TYPE_YOUTUBE)
                            @php $embed = $youtubeEmbed($selectedModule->youtube_url); @endphp
                            @if($embed)
                                <div class="ratio ratio-16x9">
                                    <iframe src="{{ $embed }}" allowfullscreen title="YouTube video"></iframe>
                                </div>
                            @else
                                <p><a href="{{ $selectedModule->youtube_url }}" target="_blank" rel="noopener">Open video link</a></p>
                            @endif
                        @elseif($selectedModule->type === \App\Models\TrainingModule::TYPE_PDF && $selectedModule->fileUrl())
                            <iframe class="w-100 rounded border" style="min-height: 420px;" src="{{ $selectedModule->fileUrl() }}"></iframe>
                        @elseif($selectedModule->type === \App\Models\TrainingModule::TYPE_PPT && $selectedModule->fileUrl())
                            <p class="text-muted">Download the presentation to view it on your device.</p>
                            <a href="{{ $selectedModule->fileUrl() }}" class="btn btn-outline-secondary" target="_blank" rel="noopener">Download file</a>
                        @else
                            <p class="text-muted">No media available for this step.</p>
                        @endif

                        @if($selectedModule->content)
                            <div class="mt-3 small text-body-secondary">{!! nl2br(e($selectedModule->content)) !!}</div>
                        @endif

                        @if(!$stepDone && !$assignment->isComplete())
                            <form class="mt-4" action="{{ route('volunteer.trainings.complete-module', [$assignment, $selectedModule]) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">Mark step complete</button>
                            </form>
                        @elseif($stepDone)
                            <p class="mt-4 mb-0 text-success small"><i class="bi bi-check-circle"></i> This step is complete.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

@elseif($training->type === \App\Models\Training::TYPE_EXTERNAL_LINK && $canAccessLearning)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">External course</h5>
            @if($training->external_url)
                <p>Open the training in a new tab, complete it on the provider’s site, then upload your certificate (PDF or image) below.</p>
                <a href="{{ $training->external_url }}" class="btn btn-primary" target="_blank" rel="noopener">Open external training</a>
            @else
                <p class="text-warning mb-0">No URL has been configured for this training yet.</p>
            @endif
        </div>
    </div>

    @if(!$assignment->isComplete())
    <div class="card mb-3">
        <div class="card-header"><h6 class="mb-0">Upload your certificate</h6></div>
        <div class="card-body">
            <form action="{{ route('volunteer.trainings.external-certificate.store', $assignment) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="external-certificate-title" class="form-label">Title <span class="text-muted">(optional)</span></label>
                    <input id="external-certificate-title" type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Udemy — Course name">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="external-certificate-file" class="form-label">Certificate file</label>
                    <input id="external-certificate-file" type="file" name="certificate" class="form-control @error('certificate') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                    @error('certificate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">PDF or image, max 10&nbsp;MB.</div>
                </div>
                <button type="submit" class="btn btn-primary">Submit for review</button>
            </form>
        </div>
    </div>
    @endif

    @if($externalCertificates->isNotEmpty())
    <div class="card">
        <div class="card-header"><h6 class="mb-0">Your submissions</h6></div>
        <ul class="list-group list-group-flush">
            @foreach($externalCertificates as $c)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $c->title }}</strong>
                    <div class="small text-muted">Submitted {{ $c->created_at->format('M j, Y g:i a') }}</div>
                    @if($c->status === \App\Models\Certificate::STATUS_REJECTED && $c->rejection_reason)
                        <div class="small text-danger mt-1">Reason: {{ $c->rejection_reason }}</div>
                    @endif
                </div>
                <div>
                    @if($c->status === \App\Models\Certificate::STATUS_PENDING)
                        <span class="badge bg-warning">Pending review</span>
                    @elseif($c->status === \App\Models\Certificate::STATUS_APPROVED)
                        <span class="badge bg-success">Approved</span>
                    @else
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

@elseif($training->type === \App\Models\Training::TYPE_PHYSICAL)
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Location</dt>
                <dd class="col-sm-9">{{ $training->location ?: '—' }}</dd>
                <dt class="col-sm-3">Starts</dt>
                <dd class="col-sm-9">{{ $training->starts_at ? $training->starts_at->format('M j, Y g:i a') : '—' }}</dd>
                <dt class="col-sm-3">Ends</dt>
                <dd class="col-sm-9">{{ $training->ends_at ? $training->ends_at->format('M j, Y g:i a') : '—' }}</dd>
                <dt class="col-sm-3">Your attendance</dt>
                <dd class="col-sm-9">
                    @if($attendance && $attendance->present)
                        <span class="badge bg-success">Recorded present</span>
                    @elseif($attendance)
                        <span class="badge bg-secondary">Not marked present</span>
                    @else
                        <span class="text-muted">Not recorded yet — your administrator will update this after the session.</span>
                    @endif
                </dd>
            </dl>
        </div>
    </div>
@endif
@endsection
