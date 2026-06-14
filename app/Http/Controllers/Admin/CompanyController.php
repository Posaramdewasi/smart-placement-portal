<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $showTrashed = $request->boolean('trashed');

        $companies = Company::query()
            ->when($showTrashed, fn ($query) => $query->onlyTrashed())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('industry', 'like', "%{$search}%")
                        ->orWhere('location_city', 'like', "%{$search}%")
                        ->orWhere('location_state', 'like', "%{$search}%")
                        ->orWhere('hr_name', 'like', "%{$search}%")
                        ->orWhere('hr_email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'search' => $search,
            'showTrashed' => $showTrashed,
        ]);
    }

    public function create(): View
    {
        return view('admin.companies.create', [
            'company' => new Company([
                'package_currency' => 'INR',
                'location_country' => 'India',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['logo']);
        $data['slug'] = Company::generateUniqueSlug($data['name']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('companies/logos', 'public');
        }

        Company::query()->create($data);

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Company created successfully.');
    }

    public function show(Company $company): View
    {
        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company): View
    {
        return view('admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): RedirectResponse
    {
        $data = $request->safe()->except(['logo', 'remove_logo']);

        if ($company->name !== $data['name']) {
            $data['slug'] = Company::generateUniqueSlug($data['name'], $company->id);
        }

        if ($request->boolean('remove_logo') && $company->logo_path) {
            Storage::disk('public')->delete($company->logo_path);
            $data['logo_path'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('companies/logos', 'public');
        }

        $company->update($data);

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Company moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $company = Company::onlyTrashed()->findOrFail($id);
        $company->restore();

        return redirect()
            ->route('admin.companies.index', ['trashed' => 1])
            ->with('success', 'Company restored successfully.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        $company = Company::onlyTrashed()->findOrFail($id);
        $company->deleteUploadedFiles();
        $company->forceDelete();

        return redirect()
            ->route('admin.companies.index', ['trashed' => 1])
            ->with('success', 'Company permanently deleted.');
    }
}
