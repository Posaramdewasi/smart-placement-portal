<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">{{ $student->full_name }}</h1>
                <p class="text-muted mb-0">{{ $student->enrollment_number }} · {{ $student->department }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    @if ($student->photo_url)
                        <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="rounded-circle border mb-3" width="140" height="140" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center mb-3" style="width: 140px; height: 140px;">
                            <i class="bi bi-person display-4 text-muted"></i>
                        </div>
                    @endif
                    <h2 class="h5 fw-semibold">{{ $student->full_name }}</h2>
                    <span class="badge text-bg-primary">{{ $student->placement_status_label }}</span>

                    @if ($student->resume_url)
                        <div class="mt-3">
                            <a href="{{ $student->resume_url }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i> Download Resume
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0 fw-semibold">Student Details</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><strong>Email:</strong> {{ $student->email }}</div>
                        <div class="col-md-6"><strong>Phone:</strong> {{ $student->phone }}</div>
                        <div class="col-md-6"><strong>Date of Birth:</strong> {{ optional($student->date_of_birth)->format('d M Y') ?? '—' }}</div>
                        <div class="col-md-6"><strong>Gender:</strong> {{ $student->gender ? ucfirst($student->gender) : '—' }}</div>
                        <div class="col-md-6"><strong>Semester:</strong> {{ $student->semester ?? '—' }}</div>
                        <div class="col-md-6"><strong>CGPA:</strong> {{ $student->cgpa ?? '—' }}</div>
                        <div class="col-12"><strong>Address:</strong> {{ $student->address ?? '—' }}</div>
                        <div class="col-md-4"><strong>City:</strong> {{ $student->city ?? '—' }}</div>
                        <div class="col-md-4"><strong>State:</strong> {{ $student->state ?? '—' }}</div>
                        <div class="col-md-4"><strong>Pincode:</strong> {{ $student->pincode ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
