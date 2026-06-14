@php
    /** @var \App\Models\Student $student */
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="enrollment_number" class="form-label fw-semibold">Enrollment Number <span class="text-danger">*</span></label>
        <input type="text" name="enrollment_number" id="enrollment_number"
               value="{{ old('enrollment_number', $student->enrollment_number) }}"
               class="form-control @error('enrollment_number') is-invalid @enderror" required>
        @error('enrollment_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="first_name" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name"
               value="{{ old('first_name', $student->first_name) }}"
               class="form-control @error('first_name') is-invalid @enderror" required>
        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="last_name" class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
        <input type="text" name="last_name" id="last_name"
               value="{{ old('last_name', $student->last_name) }}"
               class="form-control @error('last_name') is-invalid @enderror" required>
        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $student->email) }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone"
               value="{{ old('phone', $student->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
        <input type="date" name="date_of_birth" id="date_of_birth"
               value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}"
               class="form-control @error('date_of_birth') is-invalid @enderror">
        @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="gender" class="form-label fw-semibold">Gender</label>
        <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror">
            <option value="">Select gender</option>
            @foreach (\App\Models\Student::GENDERS as $value => $label)
                <option value="{{ $value }}" @selected(old('gender', $student->gender) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="department" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
        <input type="text" name="department" id="department"
               value="{{ old('department', $student->department) }}"
               class="form-control @error('department') is-invalid @enderror" required>
        @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="semester" class="form-label fw-semibold">Semester</label>
        <input type="number" name="semester" id="semester" min="1" max="12"
               value="{{ old('semester', $student->semester) }}"
               class="form-control @error('semester') is-invalid @enderror">
        @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="cgpa" class="form-label fw-semibold">CGPA</label>
        <input type="number" name="cgpa" id="cgpa" min="0" max="10" step="0.01"
               value="{{ old('cgpa', $student->cgpa) }}"
               class="form-control @error('cgpa') is-invalid @enderror">
        @error('cgpa')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="placement_status" class="form-label fw-semibold">Placement Status <span class="text-danger">*</span></label>
        <select name="placement_status" id="placement_status" class="form-select @error('placement_status') is-invalid @enderror" required>
            @foreach (\App\Models\Student::PLACEMENT_STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('placement_status', $student->placement_status ?: 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('placement_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label fw-semibold">Address</label>
        <textarea name="address" id="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address) }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="city" class="form-label fw-semibold">City</label>
        <input type="text" name="city" id="city"
               value="{{ old('city', $student->city) }}"
               class="form-control @error('city') is-invalid @enderror">
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="state" class="form-label fw-semibold">State</label>
        <input type="text" name="state" id="state"
               value="{{ old('state', $student->state) }}"
               class="form-control @error('state') is-invalid @enderror">
        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="pincode" class="form-label fw-semibold">Pincode</label>
        <input type="text" name="pincode" id="pincode"
               value="{{ old('pincode', $student->pincode) }}"
               class="form-control @error('pincode') is-invalid @enderror">
        @error('pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="photo" class="form-label fw-semibold">Photo</label>
        <input type="file" name="photo" id="photo" accept="image/*"
               class="form-control @error('photo') is-invalid @enderror">
        <div class="form-text">JPG, PNG, or WEBP. Max 2 MB.</div>
        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if ($student->photo_url)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}" class="rounded border" width="80" height="80" style="object-fit: cover;">
                @if ($student->exists)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                        <label class="form-check-label" for="remove_photo">Remove current photo</label>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="resume" class="form-label fw-semibold">Resume</label>
        <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx"
               class="form-control @error('resume') is-invalid @enderror">
        <div class="form-text">PDF, DOC, or DOCX. Max 5 MB.</div>
        @error('resume')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if ($student->resume_url)
            <div class="mt-2">
                <a href="{{ $student->resume_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-pdf me-1"></i> View Current Resume
                </a>
                @if ($student->exists)
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_resume" id="remove_resume" value="1">
                        <label class="form-check-label" for="remove_resume">Remove current resume</label>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
