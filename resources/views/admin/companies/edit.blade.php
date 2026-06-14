<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h3 mb-1 fw-bold text-dark">Edit Company</h1>
            <p class="text-muted mb-0">Update company profile for {{ $company->name }}.</p>
        </div>
    </x-slot>

    @include('admin.partials.flash-messages')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.companies._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Company
                    </button>
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
