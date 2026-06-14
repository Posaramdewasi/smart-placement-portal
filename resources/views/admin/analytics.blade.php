@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">Analytics Dashboard</h1>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Total Students</p>
                            <h3 class="mb-0">{{ $analytics['totalStudents'] }}</h3>
                        </div>
                        <i class="bi bi-people-fill text-info" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Placed Students</p>
                            <h3 class="mb-0 text-success">{{ $analytics['placedStudents'] }}</h3>
                        </div>
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Active Drives</p>
                            <h3 class="mb-0">{{ $analytics['activeDrives'] }}</h3>
                        </div>
                        <i class="bi bi-briefcase-fill text-warning" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Placement Rate</p>
                            <h3 class="mb-0">
                                {{ $analytics['totalStudents'] > 0 ? round(($analytics['placedStudents'] / $analytics['totalStudents']) * 100, 1) : 0 }}%
                            </h3>
                        </div>
                        <i class="bi bi-graph-up-arrow text-primary" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Total Companies</p>
                            <h3 class="mb-0">{{ $analytics['totalCompanies'] }}</h3>
                        </div>
                        <i class="bi bi-building text-primary" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Highest Package</p>
                            <h3 class="mb-0">₹{{ number_format($analytics['highestPackage'] ?? 0, 0) }}L</h3>
                        </div>
                        <i class="bi bi-cash-coin text-success" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Average Package</p>
                            <h3 class="mb-0">₹{{ number_format($analytics['averagePackage'] ?? 0, 0) }}L</h3>
                        </div>
                        <i class="bi bi-graph-up text-info" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Pending Applications</p>
                            <h3 class="mb-0">{{ $analytics['applicationsByStatus']['applied'] ?? 0 }}</h3>
                        </div>
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Applications by Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Applications by Branch</h5>
                </div>
                <div class="card-body">
                    <canvas id="branchChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Monthly Application Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Applied', 'Eligible', 'Rejected', 'Offered', 'Accepted'],
            datasets: [{
                data: [
                    {{ $analytics['applicationsByStatus']['applied'] ?? 0 }},
                    {{ $analytics['applicationsByStatus']['eligible'] ?? 0 }},
                    {{ $analytics['applicationsByStatus']['rejected'] ?? 0 }},
                    {{ $analytics['applicationsByStatus']['offered'] ?? 0 }},
                    {{ $analytics['applicationsByStatus']['accepted'] ?? 0 }}
                ],
                backgroundColor: [
                    '#0dcaf0',
                    '#198754',
                    '#dc3545',
                    '#0d6efd',
                    '#20c997'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Branch Chart
    const branchCtx = document.getElementById('branchChart').getContext('2d');
    new Chart(branchCtx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($analytics['placementsByBranch'] ?? [])),
            datasets: [{
                label: 'Applications',
                data: @json(array_values($analytics['placementsByBranch'] ?? [])),
                backgroundColor: '#0d6efd',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });

    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: @json($analytics['monthlyTrend']['months'] ?? []),
            datasets: [{
                label: 'Applications',
                data: @json($analytics['monthlyTrend']['data'] ?? []),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
@endsection
