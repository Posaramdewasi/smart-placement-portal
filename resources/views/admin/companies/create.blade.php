<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h3 mb-1 fw-bold text-dark">Add Company</h1>
            <p class="text-muted mb-0">Register a new recruiting partner with eligibility and package details.</p>
        </div>
    </x-slot>

    @include('admin.partials.flash-messages')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.companies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.companies._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Company
                    </button>
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
