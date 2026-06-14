@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Placement Statistics Report</h1>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('reports.placement') }}" method="GET" class="d-inline">
                <input type="hidden" name="format" value="csv">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-download me-2"></i>Export CSV
                </button>
            </form>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Students</p>
                    <h3 class="mb-0">{{ $summary['totalStudents'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Placed Students</p>
                    <h3 class="mb-0 text-success">{{ $summary['placedStudents'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Placement Rate</p>
                    <h3 class="mb-0">{{ $summary['totalStudents'] > 0 ? round(($summary['placedStudents'] / $summary['totalStudents']) * 100, 1) : 0 }}%</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Average Package</p>
                    <h3 class="mb-0">₹{{ number_format($summary['averagePackage'] ?? 0, 2) }}L</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Highest Package</p>
                    <h3 class="mb-0">₹{{ number_format($summary['highestPackage'] ?? 0, 2) }}L</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Lowest Package</p>
                    <h3 class="mb-0">₹{{ number_format($summary['lowestPackage'] ?? 0, 2) }}L</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Companies</p>
                    <h3 class="mb-0">{{ $summary['totalCompanies'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <p class="text-muted mb-1">Offers Extended</p>
                    <h3 class="mb-0">{{ $summary['offersExtended'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Branch-wise Statistics -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Branch-wise Placement Statistics</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="branchTable" class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Branch</th>
                            <th>Total Students</th>
                            <th>Placed</th>
                            <th>Placement %</th>
                            <th>Avg Package</th>
                            <th>Highest</th>
                            <th>Lowest</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($branchStats as $branch => $stats)
                            <tr>
                                <td><strong>{{ $branch }}</strong></td>
                                <td>{{ $stats['total'] }}</td>
                                <td>{{ $stats['placed'] }}</td>
                                <td>
                                    {{ $stats['total'] > 0 ? round(($stats['placed'] / $stats['total']) * 100, 1) : 0 }}%
                                </td>
                                <td>₹{{ number_format($stats['avgPackage'] ?? 0, 2) }}</td>
                                <td>₹{{ number_format($stats['highest'] ?? 0, 2) }}</td>
                                <td>₹{{ number_format($stats['lowest'] ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No data available.</td>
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
    new DataTable('#branchTable', {
        paging: false,
        searching: false,
        ordering: true,
        responsive: true
    });
</script>
@endpush
@endsection
