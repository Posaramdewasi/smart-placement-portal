@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2">
            <h1 class="h3 mb-0">{{ isset($drive) ? 'Edit Drive' : 'Create Placement Drive' }}</h1>
        </div>
    </div>

    @if($errors->any())
        <div class="row mb-4">
            <div class="col-md-8 offset-md-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Errors found:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <form action="{{ isset($drive) ? route('drives.update', $drive) : route('drives.store') }}" method="POST">
                        @csrf
                        @if(isset($drive))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>
                            <select name="company_id" id="company_id" class="form-control @error('company_id') is-invalid @enderror" required>
                                <option value="">-- Select Company --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ (isset($drive) && $drive->company_id == $company->id) || old('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="position_title" class="form-label">Position Title <span class="text-danger">*</span></label>
                            <input type="text" name="position_title" id="position_title" class="form-control @error('position_title') is-invalid @enderror"
                                value="{{ isset($drive) ? $drive->position_title : old('position_title') }}" required>
                            @error('position_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="package" class="form-label">Package (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="package" id="package" class="form-control @error('package') is-invalid @enderror"
                                        value="{{ isset($drive) ? $drive->package : old('package') }}" step="0.01" required>
                                    @error('package')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="draft" {{ (isset($drive) && $drive->status === 'draft') || old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ (isset($drive) && $drive->status === 'published') || old('status') === 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="active" {{ (isset($drive) && $drive->status === 'active') || old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="registration_deadline" class="form-label">Registration Deadline</label>
                                    <input type="datetime-local" name="registration_deadline" id="registration_deadline"
                                        class="form-control @error('registration_deadline') is-invalid @enderror"
                                        value="{{ isset($drive) && $drive->registration_deadline ? $drive->registration_deadline->format('Y-m-d\TH:i') : old('registration_deadline') }}">
                                    @error('registration_deadline')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="interview_date" class="form-label">Interview Date</label>
                                    <input type="datetime-local" name="interview_date" id="interview_date"
                                        class="form-control @error('interview_date') is-invalid @enderror"
                                        value="{{ isset($drive) && $drive->interview_date ? $drive->interview_date->format('Y-m-d\TH:i') : old('interview_date') }}">
                                    @error('interview_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="min_cgpa" class="form-label">Min CGPA Required</label>
                                    <input type="number" name="min_cgpa" id="min_cgpa" class="form-control @error('min_cgpa') is-invalid @enderror"
                                        value="{{ isset($drive) ? $drive->min_cgpa : old('min_cgpa') }}" step="0.01" min="0" max="10">
                                    @error('min_cgpa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_backlog" class="form-label">Max Backlog Allowed</label>
                                    <input type="number" name="max_backlog" id="max_backlog" class="form-control @error('max_backlog') is-invalid @enderror"
                                        value="{{ isset($drive) ? $drive->max_backlog : old('max_backlog') }}" min="0">
                                    @error('max_backlog')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Eligible Branches</label>
                            <div class="row">
                                @foreach(['CSE', 'ECE', 'EEE', 'MECH', 'CIVIL', 'IT'] as $branch)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="eligible_branches[]"
                                                value="{{ $branch }}" id="branch_{{ $branch }}"
                                                {{ isset($drive) && in_array($branch, $drive->eligible_branches ?? []) ? 'checked' : (in_array($branch, old('eligible_branches', [])) ? 'checked' : '') }}>
                                            <label class="form-check-label" for="branch_{{ $branch }}">{{ $branch }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ isset($drive) ? $drive->description : old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>{{ isset($drive) ? 'Update' : 'Create' }}
                            </button>
                            <a href="{{ route('drives.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
