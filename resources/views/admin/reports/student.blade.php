@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Student Placement Report</h1>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('reports.student') }}" method="GET" class="d-inline">
                <input type="hidden" name="format" value="csv">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-download me-2"></i>Export CSV
                </button>
            </form>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Filters</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.student') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="branch" class="form-label">Branch</label>
                    <select name="branch" id="branch" class="form-select">
                        <option value="">All Branches</option>
                        <option value="CSE" {{ request('branch') === 'CSE' ? 'selected' : '' }}>CSE</option>
                        <option value="ECE" {{ request('branch') === 'ECE' ? 'selected' : '' }}>ECE</option>
                        <option value="EEE" {{ request('branch') === 'EEE' ? 'selected' : '' }}>EEE</option>
                        <option value="MECH" {{ request('branch') === 'MECH' ? 'selected' : '' }}>MECH</option>
                        <option value="CIVIL" {{ request('branch') === 'CIVIL' ? 'selected' : '' }}>CIVIL</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All</option>
                        <option value="placed" {{ request('status') === 'placed' ? 'selected' : '' }}>Placed</option>
                        <option value="not-placed" {{ request('status') === 'not-placed' ? 'selected' : '' }}>Not Placed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="min_cgpa" class="form-label">Min CGPA</label>
                    <input type="number" name="min_cgpa" id="min_cgpa" class="form-control" value="{{ request('min_cgpa') }}" step="0.01" min="0" max="10">
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ route('reports.student') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="reportTable" class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Roll No</th>
                            <th>Branch</th>
                            <th>CGPA</th>
                            <th>Backlogs</th>
                            <th>Status</th>
                            <th>Offers</th>
                            <th>Package</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            @php
                                $offered = $student->jobApplications->where('status', 'offered')->first();
                                $accepted = $student->jobApplications->where('status', 'accepted')->first();
                            @endphp
                            <tr>
                                <td>{{ $student->user->name }}</td>
                                <td>{{ $student->roll_number }}</td>
                                <td>{{ $student->branch }}</td>
                                <td>{{ number_format($student->cgpa, 2) }}</td>
                                <td>{{ $student->backlog ?? 0 }}</td>
                                <td>
                                    @if($accepted)
                                        <span class="badge bg-success">Placed</span>
                                    @elseif($offered)
                                        <span class="badge bg-info">Offered</span>
                                    @elseif($student->jobApplications->count() > 0)
                                        <span class="badge bg-secondary">Applied</span>
                                    @else
                                        <span class="badge bg-danger">Not Placed</span>
                                    @endif
                                </td>
                                <td>{{ $student->jobApplications->count() }}</td>
                                <td>
                                    @if($accepted)
                                        ₹{{ number_format($accepted->placementDrive->package, 2) }}
                                    @elseif($offered)
                                        ₹{{ number_format($offered->placementDrive->package, 2) }} (Offer)
                                    @else
                                        --
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    new DataTable('#reportTable', {
        paging: false,
        searching: true,
        ordering: true,
        responsive: true
    });
</script>
@endpush
@endsection
