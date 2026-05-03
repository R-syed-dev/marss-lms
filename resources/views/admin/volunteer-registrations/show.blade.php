@extends('layouts.admin')

@section('title', 'Registration #'.$volunteer_application->id)
@section('heading', 'Volunteer registration #'.$volunteer_application->id)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.volunteer-registrations.index') }}">Registrations</a></li>
<li class="breadcrumb-item active">#{{ $volunteer_application->id }}</li>
@endsection

@section('content')
@php
    $data = $volunteer_application->application_data ?? [];
@endphp

<div class="card mb-3">
    <div class="card-header"><h3 class="card-title mb-0">Volunteer</h3></div>
    <div class="card-body">
        <p class="mb-1"><strong>Name:</strong> {{ $volunteer_application->user->name ?? '—' }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $volunteer_application->user->email ?? '—' }}</p>
        <p class="mb-0"><strong>Submitted at:</strong> {{ $volunteer_application->submitted_at?->format('Y-m-d H:i') ?? '—' }}</p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h3 class="card-title mb-0">Application</h3></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fields as $field)
                        @if(!is_array($field) || empty($field['name']))
                            @continue
                        @endif
                        @php
                            $name = (string) $field['name'];
                            $label = $field['label'] ?? $name;
                            $type = $field['type'] ?? 'text';
                            $raw = $data[$name] ?? null;
                            if ($type === 'checkbox') {
                                $display = $raw ? 'Yes' : 'No';
                            } elseif ($raw === null || $raw === '') {
                                $display = '—';
                            } else {
                                $display = is_scalar($raw) ? (string) $raw : json_encode($raw);
                            }
                        @endphp
                        <tr>
                            <td class="text-muted" style="width: 35%;">{{ $label }}</td>
                            <td style="white-space: pre-wrap;">{{ $display }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title mb-0">Volunteer signature</h3></div>
    <div class="card-body">
        @if($volunteer_application->volunteer_signature_path)
            <img src="{{ \App\Support\PublicDiskUrl::make($volunteer_application->volunteer_signature_path) }}" alt="" class="img-fluid border rounded" style="max-height: 200px;">
        @else
            <p class="text-muted mb-0">None</p>
        @endif
    </div>
</div>
@endsection
