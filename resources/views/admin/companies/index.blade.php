<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">Company Management</h1>
                <p class="text-muted mb-0">Manage recruiting partners, eligibility, packages, and HR contacts.</p>
            </div>
            @unless ($showTrashed)
                <a href="{{ route('admin.companies.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Company
                </a>
            @endunless
        </div>
    </x-slot>

    @include('admin.partials.flash-messages')

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.companies.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label fw-semibold">Search</label>
                    <input type="text" name="search" id="search" value="{{ $search }}"
                           class="form-control" placeholder="Company name, industry, location, HR...">
                </div>
                <div class="col-md-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="trashed" id="trashed" value="1"
                               @checked($showTrashed) onchange="this.form.submit()">
                        <label class="form-check-label" for="trashed">Show deleted records</label>
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="companies-table" class="table table-striped table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Logo</th>
                            <th>Company</th>
                            <th>Industry</th>
                            <th>Location</th>
                            <th>Package</th>
                            <th>HR Contact</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr>
                                <td>
                                    @if ($company->logo_url)
                                        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="rounded border" width="40" height="40" style="object-fit: contain;">
                                    @else
                                        <div class="rounded bg-light border d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-building text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $company->name }}</td>
                                <td>{{ $company->industry ?? '—' }}</td>
                                <td>{{ $company->full_location }}</td>
                                <td>{{ $company->package_range }}</td>
                                <td>
                                    <div>{{ $company->hr_name }}</div>
                                    <small class="text-muted">{{ $company->hr_email }}</small>
                                </td>
                                <td>
                                    @if ($company->is_active)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        @if ($showTrashed)
                                            <form action="{{ route('admin.companies.restore', $company->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success" title="Restore">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.companies.force-destroy', $company->id) }}" method="POST"
                                                  onsubmit="return confirm('Permanently delete this company?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Permanently">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-outline-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.companies.destroy', $company) }}" method="POST"
                                                  onsubmit="return confirm('Move this company to trash?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No companies found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Showing {{ $companies->firstItem() ?? 0 }} to {{ $companies->lastItem() ?? 0 }} of {{ $companies->total() }} records
                </div>
                {{ $companies->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/datatables.js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                initDataTable('#companies-table');
            });
        </script>
    @endpush
</x-app-layout>
