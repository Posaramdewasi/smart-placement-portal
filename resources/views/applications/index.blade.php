@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">My Applications</h1>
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
                <table id="applicationsTable" class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Company</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Eligibility</th>
                            <th>Applied</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td>
                                    <strong>{{ $app->placementDrive->company->name }}</strong>
                                </td>
                                <td>{{ $app->placementDrive->position_title }}</td>
                                <td>
                                    <span class="badge bg-{{
                                        $app->status === 'accepted' ? 'success' :
                                        ($app->status === 'rejected' ? 'danger' :
                                        ($app->status === 'offered' ? 'info' : 'secondary'))
                                    }}">
                                        {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($app->status === 'eligible')
                                        <span class="badge bg-success">Eligible</span>
                                    @elseif($app->status === 'rejected')
                                        <span class="badge bg-danger">Not Eligible</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $app->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('applications.show', $app) }}" class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($app->status === 'offered')
                                            <form action="{{ route('applications.acceptOffer', $app) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success btn-sm" title="Accept">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('applications.rejectOffer', $app) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Reject">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @elseif($app->status !== 'accepted' && $app->status !== 'rejected')
                                            <form action="{{ route('applications.withdraw', $app) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-warning btn-sm" onclick="return confirm('Withdraw application?')" title="Withdraw">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="text-muted">You haven't applied to any placement drives yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($applications->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $applications->links() }}
                </div>
            @endif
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
