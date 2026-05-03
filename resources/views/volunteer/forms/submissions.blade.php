@extends('layouts.volunteer')
@section('title', 'My form submissions')
@section('heading', 'My form submissions')
@section('breadcrumb')
<li class="breadcrumb-item active">Listing</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">{{ __('Submitted forms') }}</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>{{ __('Form') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Updated') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                    <tr>
                        <td>{{ $s->form->title ?? '—' }}</td>
                        <td>
                            @if($s->isSubmitted())
                                <span class="badge bg-success">{{ __('Submitted') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Draft') }}</span>
                            @endif
                        </td>
                        <td>{{ $s->updated_at?->format('Y-m-d H:i') }}</td>
                        <td><a href="{{ route('volunteer.forms.fill') }}" class="btn btn-sm btn-outline-primary">{{ __('Open') }}</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted px-3 py-4">{{ __('No submissions yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($submissions->hasPages())
    <div class="card-footer">{{ $submissions->links() }}</div>
    @endif
</div>
@endsection
