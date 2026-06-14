@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Company Recruitment Report</h1>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('reports.company') }}" method="GET" class="d-inline">
                <input type="hidden" name="format" value="csv">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-download me-2"></i>Export CSV
                </button>
            </form>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="reportTable" class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Company</th>
                            <th>Position</th>
                            <th>Package</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Eligible</th>
                            <th>Offers</th>
                            <th>Accepted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drives as $drive)
                            <tr>
                                <td>
                                    <strong>{{ $drive->company->name }}</strong>
                                </td>
                                <td>{{ $drive->position_title }}</td>
                                <td>₹{{ number_format($drive->package, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $drive->status === 'active' ? 'success' : ($drive->status === 'draft' ? 'secondary' : 'danger') }}">
                                        {{ ucfirst($drive->status) }}
                                    </span>
                                </td>
                                <td>{{ $drive->jobApplications->count() }}</td>
                                <td>{{ $drive->jobApplications->where('status', 'eligible')->count() }}</td>
                                <td>{{ $drive->jobApplications->where('status', 'offered')->count() }}</td>
                                <td>{{ $drive->jobApplications->where('status', 'accepted')->count() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No placement drives found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($drives->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $drives->links() }}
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
