@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ $drive->position_title }} @ {{ $drive->company->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            @can('update', $drive)
                <a href="{{ route('drives.edit', $drive) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
            @endcan
            @auth
                @if($drive->isActive() && $drive->isRegistrationOpen())
                    @if(!$studentHasApplied)
                        <a href="{{ route('applications.create', ['drive' => $drive->id]) }}" class="btn btn-success btn-sm">
                            <i class="bi bi-check-circle me-2"></i>Apply Now
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>
                            <i class="bi bi-check-circle me-2"></i>Already Applied
                        </button>
                    @endif
                @endif
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Drive Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Status</label>
                            <p>
                                <span class="badge bg-{{ $drive->status === 'active' ? 'success' : ($drive->status === 'draft' ? 'secondary' : 'danger') }}">
                                    {{ ucfirst($drive->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Position</label>
                            <p>{{ $drive->position_title }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Package</label>
                            <p class="h5">₹{{ number_format($drive->package, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Company</label>
                            <p>
                                <a href="{{ route('companies.show', $drive->company) }}">{{ $drive->company->name }}</a>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Registration Deadline</label>
                            <p>{{ $drive->registration_deadline?->format('F d, Y') ?? 'Not set' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Interview Date</label>
                            <p>{{ $drive->interview_date?->format('F d, Y') ?? 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Min CGPA Required</label>
                            <p>{{ $drive->min_cgpa ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Max Backlog Allowed</label>
                            <p>{{ $drive->max_backlog ?? 'N/A' }}</p>
                        </div>
                    </div>

                    @if($drive->eligible_branches)
                        <div class="mb-3">
                            <label class="form-label text-muted">Eligible Branches</label>
                            <div>
                                @foreach($drive->eligible_branches as $branch)
                                    <span class="badge bg-info">{{ $branch }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($drive->description)
                        <div class="mb-3">
                            <label class="form-label text-muted">Description</label>
                            <p>{{ $drive->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Total Applications</label>
                        <p class="h4">{{ $drive->jobApplications->count() }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Eligible</label>
                        <p class="h4 text-success">{{ $drive->jobApplications->where('status', 'eligible')->count() }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Offers Extended</label>
                        <p class="h4 text-info">{{ $drive->jobApplications->where('status', 'offered')->count() }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Accepted</label>
                        <p class="h4 text-primary">{{ $drive->jobApplications->where('status', 'accepted')->count() }}</p>
                    </div>
                </div>
            </div>

            @if(!$drive->isRegistrationOpen())
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Registration is closed for this drive.
                </div>
            @endif

            @if($eligibilityMessage && !$canApply)
                <div class="alert alert-danger">
                    <strong>Ineligible:</strong> {{ $eligibilityMessage }}
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Applications</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="applicationsTable" class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Status</th>
                            <th>Applied</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drive->jobApplications as $application)
                            <tr>
                                <td>{{ $application->student->user->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $application->status === 'accepted' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('applications.show', $application) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">No applications yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    new DataTable('#applicationsTable', {
        paging: false,
        searching: true,
        ordering: true,
        responsive: true
    });
</script>
@endpush
@endsection
