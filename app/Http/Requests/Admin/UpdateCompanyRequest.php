<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'industry' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'eligibility_criteria' => ['nullable', 'string', 'max:2000'],
            'min_cgpa' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'allowed_branches' => ['nullable', 'string', 'max:1000'],
            'package_min' => ['nullable', 'numeric', 'min:0'],
            'package_max' => ['nullable', 'numeric', 'min:0', 'gte:package_min'],
            'package_currency' => ['required', 'string', 'max:10'],
            'location_city' => ['nullable', 'string', 'max:100'],
            'location_state' => ['nullable', 'string', 'max:100'],
            'location_country' => ['required', 'string', 'max:100'],
            'location_address' => ['nullable', 'string', 'max:500'],
            'hr_name' => ['required', 'string', 'max:150'],
            'hr_email' => ['required', 'email', 'max:255'],
            'hr_phone' => ['required', 'string', 'max:20'],
            'hr_designation' => ['nullable', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'min_cgpa' => 'minimum CGPA',
            'package_min' => 'minimum package',
            'package_max' => 'maximum package',
            'package_currency' => 'package currency',
            'location_city' => 'city',
            'location_state' => 'state',
            'location_country' => 'country',
            'location_address' => 'address',
            'hr_name' => 'HR name',
            'hr_email' => 'HR email',
            'hr_phone' => 'HR phone',
            'hr_designation' => 'HR designation',
            'eligibility_criteria' => 'eligibility criteria',
            'allowed_branches' => 'allowed branches',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
