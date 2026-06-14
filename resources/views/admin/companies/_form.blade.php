@php
    /** @var \App\Models\Company $company */
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $company->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="industry" class="form-label fw-semibold">Industry</label>
        <input type="text" name="industry" id="industry"
               value="{{ old('industry', $company->industry) }}"
               class="form-control @error('industry') is-invalid @enderror">
        @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="website" class="form-label fw-semibold">Website</label>
        <input type="url" name="website" id="website"
               value="{{ old('website', $company->website) }}"
               class="form-control @error('website') is-invalid @enderror" placeholder="https://example.com">
        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="logo" class="form-label fw-semibold">Company Logo</label>
        <input type="file" name="logo" id="logo" accept="image/*"
               class="form-control @error('logo') is-invalid @enderror">
        <div class="form-text">JPG, PNG, WEBP, or SVG. Max 2 MB.</div>
        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if ($company->logo_url)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="rounded border" width="80" height="80" style="object-fit: contain;">
                @if ($company->exists)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_logo" id="remove_logo" value="1">
                        <label class="form-check-label" for="remove_logo">Remove current logo</label>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Description</label>
        <textarea name="description" id="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $company->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <h3 class="h6 fw-semibold text-primary border-bottom pb-2">Eligibility Criteria</h3>
    </div>

    <div class="col-md-4">
        <label for="min_cgpa" class="form-label fw-semibold">Minimum CGPA</label>
        <input type="number" name="min_cgpa" id="min_cgpa" min="0" max="10" step="0.01"
               value="{{ old('min_cgpa', $company->min_cgpa) }}"
               class="form-control @error('min_cgpa') is-invalid @enderror">
        @error('min_cgpa')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="allowed_branches" class="form-label fw-semibold">Allowed Branches</label>
        <input type="text" name="allowed_branches" id="allowed_branches"
               value="{{ old('allowed_branches', $company->allowed_branches) }}"
               class="form-control @error('allowed_branches') is-invalid @enderror"
               placeholder="CSE, IT, ECE, Mechanical">
        @error('allowed_branches')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="eligibility_criteria" class="form-label fw-semibold">Detailed Eligibility Criteria</label>
        <textarea name="eligibility_criteria" id="eligibility_criteria" rows="4"
                  class="form-control @error('eligibility_criteria') is-invalid @enderror"
                  placeholder="No active backlogs, minimum 75% attendance, etc.">{{ old('eligibility_criteria', $company->eligibility_criteria) }}</textarea>
        @error('eligibility_criteria')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <h3 class="h6 fw-semibold text-primary border-bottom pb-2">Package Details</h3>
    </div>

    <div class="col-md-4">
        <label for="package_min" class="form-label fw-semibold">Minimum Package (LPA)</label>
        <input type="number" name="package_min" id="package_min" min="0" step="0.01"
               value="{{ old('package_min', $company->package_min) }}"
               class="form-control @error('package_min') is-invalid @enderror">
        @error('package_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="package_max" class="form-label fw-semibold">Maximum Package (LPA)</label>
        <input type="number" name="package_max" id="package_max" min="0" step="0.01"
               value="{{ old('package_max', $company->package_max) }}"
               class="form-control @error('package_max') is-invalid @enderror">
        @error('package_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="package_currency" class="form-label fw-semibold">Currency <span class="text-danger">*</span></label>
        <input type="text" name="package_currency" id="package_currency"
               value="{{ old('package_currency', $company->package_currency ?: 'INR') }}"
               class="form-control @error('package_currency') is-invalid @enderror" required>
        @error('package_currency')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <h3 class="h6 fw-semibold text-primary border-bottom pb-2">Location</h3>
    </div>

    <div class="col-md-4">
        <label for="location_city" class="form-label fw-semibold">City</label>
        <input type="text" name="location_city" id="location_city"
               value="{{ old('location_city', $company->location_city) }}"
               class="form-control @error('location_city') is-invalid @enderror">
        @error('location_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="location_state" class="form-label fw-semibold">State</label>
        <input type="text" name="location_state" id="location_state"
               value="{{ old('location_state', $company->location_state) }}"
               class="form-control @error('location_state') is-invalid @enderror">
        @error('location_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="location_country" class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
        <input type="text" name="location_country" id="location_country"
               value="{{ old('location_country', $company->location_country ?: 'India') }}"
               class="form-control @error('location_country') is-invalid @enderror" required>
        @error('location_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="location_address" class="form-label fw-semibold">Full Address</label>
        <textarea name="location_address" id="location_address" rows="2"
                  class="form-control @error('location_address') is-invalid @enderror">{{ old('location_address', $company->location_address) }}</textarea>
        @error('location_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <h3 class="h6 fw-semibold text-primary border-bottom pb-2">HR Details</h3>
    </div>

    <div class="col-md-6">
        <label for="hr_name" class="form-label fw-semibold">HR Name <span class="text-danger">*</span></label>
        <input type="text" name="hr_name" id="hr_name"
               value="{{ old('hr_name', $company->hr_name) }}"
               class="form-control @error('hr_name') is-invalid @enderror" required>
        @error('hr_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="hr_designation" class="form-label fw-semibold">HR Designation</label>
        <input type="text" name="hr_designation" id="hr_designation"
               value="{{ old('hr_designation', $company->hr_designation) }}"
               class="form-control @error('hr_designation') is-invalid @enderror">
        @error('hr_designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="hr_email" class="form-label fw-semibold">HR Email <span class="text-danger">*</span></label>
        <input type="email" name="hr_email" id="hr_email"
               value="{{ old('hr_email', $company->hr_email) }}"
               class="form-control @error('hr_email') is-invalid @enderror" required>
        @error('hr_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="hr_phone" class="form-label fw-semibold">HR Phone <span class="text-danger">*</span></label>
        <input type="text" name="hr_phone" id="hr_phone"
               value="{{ old('hr_phone', $company->hr_phone) }}"
               class="form-control @error('hr_phone') is-invalid @enderror" required>
        @error('hr_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   @checked(old('is_active', $company->is_active ?? true))>
            <label class="form-check-label fw-semibold" for="is_active">Active Company</label>
        </div>
    </div>
</div>
