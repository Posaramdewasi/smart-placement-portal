@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Application Details</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('applications.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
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
                    <h5 class="mb-0">Application Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Company</label>
                            <p>
                                <strong>{{ $application->placementDrive->company->name }}</strong>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Position</label>
                            <p>{{ $application->placementDrive->position_title }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Student</label>
                            <p>{{ $application->student->user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Branch</label>
                            <p>{{ $application->student->branch }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">CGPA</label>
                            <p>{{ number_format($application->student->cgpa, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Backlogs</label>
                            <p>{{ $application->student->backlog ?? 0 }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Applied On</label>
                            <p>{{ $application->created_at->format('F d, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Last Updated</label>
                            <p>{{ $application->updated_at->format('F d, Y h:i A') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Resume Link</label>
                        <p>
                            @if($application->resume_link)
                                <a href="{{ $application->resume_link }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download me-2"></i>Download Resume
                                </a>
                            @else
                                <span class="text-muted">No resume uploaded</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Drive Requirements</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Package</label>
                            <p class="h5">₹{{ number_format($application->placementDrive->package, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Min CGPA</label>
                            <p>{{ $application->placementDrive->min_cgpa ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Max Backlog</label>
                            <p>{{ $application->placementDrive->max_backlog ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Eligible Branches</label>
                            <p>
                                @foreach($application->placementDrive->eligible_branches as $branch)
                                    <span class="badge bg-info">{{ $branch }}</span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Status</h5>
                </div>
                <div class="card-body text-center">
                    <p class="mb-3">
                        <span class="badge bg-lg p-3 bg-{{
                            $application->status === 'accepted' ? 'success' :
                            ($application->status === 'rejected' ? 'danger' :
                            ($application->status === 'offered' ? 'info' : 'secondary'))
                        }}">
                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                        </span>
                    </p>

                    @if($application->status === 'offered')
                        <div class="alert alert-info mb-3">
                            <strong>Offer Pending!</strong>
                            <p class="mb-0">Please accept or reject the offer.</p>
                        </div>
                        <form action="{{ route('applications.acceptOffer', $application) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-check-circle me-2"></i>Accept Offer
                            </button>
                        </form>
                        <form action="{{ route('applications.rejectOffer', $application) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-x-circle me-2"></i>Reject Offer
                            </button>
                        </form>
                    @elseif($application->status !== 'accepted' && $application->status !== 'rejected')
                        <form action="{{ route('applications.withdraw', $application) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Withdraw this application?')">
                                <i class="bi bi-arrow-repeat me-2"></i>Withdraw Application
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            {{ $application->status === 'accepted' ? 'Application Accepted' : 'Application Rejected' }}
                        </button>
                    @endif
                </div>
            </div>

            @if($application->offer_status)
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Offer Details</h5>
                    </div>
                    <div class="card-body">
                        <label class="form-label text-muted">Offer Status</label>
                        <p>
                            <span class="badge bg-{{ $application->offer_status === 'accepted' ? 'success' : 'secondary' }}">
                                {{ ucfirst($application->offer_status) }}
                            </span>
                        </p>

                        @if($application->offer_date)
                            <label class="form-label text-muted">Offer Date</label>
                            <p>{{ $application->offer_date->format('F d, Y') }}</p>
                        @endif

                        @if($application->offer_response_date)
                            <label class="form-label text-muted">Response Date</label>
                            <p>{{ $application->offer_response_date->format('F d, Y') }}</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
