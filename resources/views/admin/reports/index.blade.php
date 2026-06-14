@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">Reports</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center mb-4">
                <div class="card-body py-5">
                    <i class="bi bi-people-fill text-primary mb-3" style="font-size: 3rem;"></i>
                    <h5>Student Report</h5>
                    <p class="text-muted">View and export student placement data</p>
                    <a href="{{ route('reports.student') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-right me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center mb-4">
                <div class="card-body py-5">
                    <i class="bi bi-building text-success mb-3" style="font-size: 3rem;"></i>
                    <h5>Company Report</h5>
                    <p class="text-muted">View and export company recruitment data</p>
                    <a href="{{ route('reports.company') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-arrow-right me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center mb-4">
                <div class="card-body py-5">
                    <i class="bi bi-briefcase-fill text-warning mb-3" style="font-size: 3rem;"></i>
                    <h5>Placement Report</h5>
                    <p class="text-muted">View and export overall placement statistics</p>
                    <a href="{{ route('reports.placement') }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-arrow-right me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
