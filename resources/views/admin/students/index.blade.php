<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">Student Management</h1>
                <p class="text-muted mb-0">Manage student records, documents, and placement status.</p>
            </div>
            @unless ($showTrashed)
                <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Student
                </a>
            @endunless
        </div>
    </x-slot>

    @include('admin.partials.flash-messages')

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.students.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label fw-semibold">Search</label>
                    <input type="text" name="search" id="search" value="{{ $search }}"
                           class="form-control" placeholder="Name, enrollment, email, department, city...">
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
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="students-table" class="table table-striped table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Photo</th>
                            <th>Enrollment</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>CGPA</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>
                                    @if ($student->photo_url)
                                        <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="rounded-circle border" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $student->enrollment_number }}</td>
                                <td>{{ $student->full_name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->department }}</td>
                                <td>{{ $student->cgpa ?? '—' }}</td>
                                <td>
                                    <span class="badge text-bg-secondary">{{ $student->placement_status_label }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        @if ($showTrashed)
                                            <form action="{{ route('admin.students.restore', $student->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success" title="Restore">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.students.force-destroy', $student->id) }}" method="POST"
                                                  onsubmit="return confirm('Permanently delete this student?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Permanently">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-info" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                                  onsubmit="return confirm('Move this student to trash?')">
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
                                <td colspan="8" class="text-center text-muted py-4">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} records
                </div>
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/datatables.js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                initDataTable('#students-table');
            });
        </script>
    @endpush
</x-app-layout>
