@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2">
            <h1 class="h3 mb-0">Apply for {{ $drive->position_title }}</h1>
            <p class="text-muted">{{ $drive->company->name }}</p>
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
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Eligibility Check</h5>
                </div>
                <div class="card-body">
                    @php
                        $student = auth()->user()->student;
                        $eligibility = $drive->canStudentApply($student->id);
                        $message = $drive->getEligibilityMessage($student);
                    @endphp

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Your CGPA</label>
                            <p class="h5">{{ number_format($student->cgpa, 2) }}</p>
                            <small class="text-muted">Required: {{ $drive->min_cgpa ?? 'No minimum' }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Your Backlogs</label>
                            <p class="h5">{{ $student->backlog ?? 0 }}</p>
                            <small class="text-muted">Maximum allowed: {{ $drive->max_backlog ?? 'No limit' }}</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Your Branch</label>
                            <p>{{ $student->branch }}</p>
                            @if($drive->eligible_branches)
                                <small class="text-muted">Eligible: {{ implode(', ', $drive->eligible_branches) }}</small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Status</label>
                            <p>
                                @if($eligibility)
                                    <span class="badge bg-success">You are eligible!</span>
                                @else
                                    <span class="badge bg-danger">You are not eligible</span>
                                    <div class="mt-2">
                                        <small class="text-danger">{{ $message }}</small>
                                    </div>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if(!$eligibility)
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Cannot Apply:</strong> {{ $message }}
                </div>
            @else
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('applications.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="placement_drive_id" value="{{ $drive->id }}">

                            <div class="mb-3">
                                <label for="resume_link" class="form-label">Resume Link/URL</label>
                                <input type="url" name="resume_link" id="resume_link" class="form-control @error('resume_link') is-invalid @enderror"
                                    value="{{ old('resume_link') }}" placeholder="https://example.com/resume.pdf">
                                <small class="text-muted">Provide a link to your resume (Google Drive, Dropbox, etc.)</small>
                                @error('resume_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="cover_letter" class="form-label">Cover Letter (Optional)</label>
                                <textarea name="cover_letter" id="cover_letter" class="form-control @error('cover_letter') is-invalid @enderror" rows="5"
                                    placeholder="Tell us why you're interested in this position...">{{ old('cover_letter') }}</textarea>
                                @error('cover_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>Submit Application
                                </button>
                                <a href="{{ route('drives.show', $drive) }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
