<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">{{ $company->name }}</h1>
                <p class="text-muted mb-0">{{ $company->industry ?? 'Industry not specified' }} · {{ $company->full_location }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    @if ($company->logo_url)
                        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="rounded border mb-3 p-2" width="160" height="120" style="object-fit: contain;">
                    @else
                        <div class="rounded bg-light border d-inline-flex align-items-center justify-content-center mb-3" style="width: 160px; height: 120px;">
                            <i class="bi bi-building display-4 text-muted"></i>
                        </div>
                    @endif
                    <h2 class="h5 fw-semibold">{{ $company->name }}</h2>
                    @if ($company->is_active)
                        <span class="badge text-bg-success">Active</span>
                    @else
                        <span class="badge text-bg-secondary">Inactive</span>
                    @endif
                    @if ($company->website)
                        <div class="mt-3">
                            <a href="{{ $company->website }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-globe me-1"></i> Visit Website
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0 fw-semibold">Company Overview</h2>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $company->description ?? 'No description provided.' }}</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0 fw-semibold">Eligibility Criteria</h2>
                        </div>
                        <div class="card-body">
                            <p><strong>Minimum CGPA:</strong> {{ $company->min_cgpa ?? 'Not specified' }}</p>
                            <p><strong>Allowed Branches:</strong> {{ $company->allowed_branches ?? 'Not specified' }}</p>
                            <p class="mb-0"><strong>Details:</strong><br>{{ $company->eligibility_criteria ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0 fw-semibold">Package &amp; Location</h2>
                        </div>
                        <div class="card-body">
                            <p><strong>Package Range:</strong> {{ $company->package_range }}</p>
                            <p><strong>Location:</strong> {{ $company->full_location }}</p>
                            <p class="mb-0"><strong>Address:</strong><br>{{ $company->location_address ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0 fw-semibold">HR Contact Details</h2>
                        </div>
                        <div class="card-body row g-3">
                            <div class="col-md-3"><strong>Name:</strong> {{ $company->hr_name }}</div>
                            <div class="col-md-3"><strong>Designation:</strong> {{ $company->hr_designation ?? '—' }}</div>
                            <div class="col-md-3"><strong>Email:</strong> {{ $company->hr_email }}</div>
                            <div class="col-md-3"><strong>Phone:</strong> {{ $company->hr_phone }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
