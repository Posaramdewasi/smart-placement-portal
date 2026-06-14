<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-wrapper d-flex align-items-center justify-content-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow mb-4" style="width: 88px; height: 88px;">
                        <i class="bi bi-mortarboard-fill text-primary display-6"></i>
                    </div>
                    <h1 class="display-5 fw-bold mb-3">{{ config('app.name') }}</h1>
                    <p class="lead text-white-50 mb-5">
                        A production-ready platform for student management, placement coordination,
                        faculty oversight, and company recruitment.
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-5">
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-plus me-2"></i> Register as Student
                        </a>
                    </div>

                    <div class="row g-4 text-start">
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white h-100">
                                <div class="card-body">
                                    <i class="bi bi-people fs-3 mb-2"></i>
                                    <h2 class="h5">Role-Based Access</h2>
                                    <p class="small text-white-50 mb-0">Super Admin, Placement Officer, Faculty, Student, and Company HR portals.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white h-100">
                                <div class="card-body">
                                    <i class="bi bi-briefcase fs-3 mb-2"></i>
                                    <h2 class="h5">Placement Management</h2>
                                    <p class="small text-white-50 mb-0">Coordinate drives, track readiness, and connect students with employers.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white h-100">
                                <div class="card-body">
                                    <i class="bi bi-shield-check fs-3 mb-2"></i>
                                    <h2 class="h5">Secure Authentication</h2>
                                    <p class="small text-white-50 mb-0">Login, registration, password reset, and profile management built in.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
