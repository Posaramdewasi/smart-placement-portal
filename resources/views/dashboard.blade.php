<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h3 mb-1 fw-bold text-dark">{{ $stats['title'] }}</h1>
            <p class="text-muted mb-0">{{ $stats['subtitle'] }}</p>
        </div>
    </x-slot>

    <div class="row g-4 mb-4">
        @foreach ($stats['cards'] as $card)
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }}">
                            <i class="bi bi-{{ $card['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $card['label'] }}</div>
                            <div class="fs-4 fw-bold">{{ $card['value'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h2 class="h5 mb-0 fw-semibold">Welcome, {{ $user->name }}</h2>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        You are logged in as <strong>{{ $user->roleLabel() }}</strong>.
                        Use the sidebar to navigate portal features available to your role.
                    </p>

                    @if ($user->isSuperAdmin() || $user->isPlacementOfficer())
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-mortarboard me-1"></i> Manage Students
                            </a>
                            <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-building me-1"></i> Manage Companies
                            </a>
                            <a href="{{ route('admin.students.create') }}" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Add Student
                            </a>
                            <a href="{{ route('admin.companies.create') }}" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Add Company
                            </a>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="alert alert-success mb-0">
                            {{ session('status') }}
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Your dashboard displays live data from students, companies, and portal users.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h2 class="h5 mb-0 fw-semibold">Users by Role</h2>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach ($stats['role_counts'] as $slug => $count)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class="text-capitalize">{{ str_replace('_', ' ', $slug) }}</span>
                                <span class="badge text-bg-secondary rounded-pill">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
