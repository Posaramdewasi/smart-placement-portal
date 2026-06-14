@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">Placement Drives</h1>
        </div>
        <div class="col-md-6 text-end">
            @can('create', App\Models\PlacementDrive::class)
                <a href="{{ route('drives.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Create Drive
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="drivesTable" class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Company</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Registration Deadline</th>
                            <th>Interview Date</th>
                            <th>Package</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drives as $drive)
                            <tr>
                                <td>
                                    <strong>{{ $drive->company->name }}</strong>
                                </td>
                                <td>{{ $drive->position_title }}</td>
                                <td>
                                    <span class="badge bg-{{ $drive->status === 'active' ? 'success' : ($drive->status === 'draft' ? 'secondary' : 'danger') }}">
                                        {{ ucfirst($drive->status) }}
                                    </span>
                                </td>
                                <td>{{ $drive->registration_deadline?->format('M d, Y') }}</td>
                                <td>{{ $drive->interview_date?->format('M d, Y') }}</td>
                                <td>₹{{ number_format($drive->package, 2) }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('drives.show', $drive) }}" class="btn btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $drive)
                                            <a href="{{ route('drives.edit', $drive) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $drive)
                                            <form action="{{ route('drives.destroy', $drive) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <p class="text-muted">No placement drives found.</p>
                                </td>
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
    new DataTable('#drivesTable', {
        paging: false,
        searching: true,
        ordering: true,
        responsive: true
    });
</script>
@endpush
@endsection
