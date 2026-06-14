<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $showTrashed = $request->boolean('trashed');

        $students = Student::query()
            ->when($showTrashed, fn ($query) => $query->onlyTrashed())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('enrollment_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'search' => $search,
            'showTrashed' => $showTrashed,
        ]);
    }

    public function create(): View
    {
        return view('admin.students.create', [
            'student' => new Student,
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'resume']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        }

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('students/resumes', 'public');
        }

        Student::query()->create($data);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student): View
    {
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'resume', 'remove_photo', 'remove_resume']);

        if ($request->boolean('remove_photo') && $student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
            $data['photo_path'] = null;
        }

        if ($request->boolean('remove_resume') && $student->resume_path) {
            Storage::disk('public')->delete($student->resume_path);
            $data['resume_path'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        }

        if ($request->hasFile('resume')) {
            if ($student->resume_path) {
                Storage::disk('public')->delete($student->resume_path);
            }

            $data['resume_path'] = $request->file('resume')->store('students/resumes', 'public');
        }

        $student->update($data);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->restore();

        return redirect()
            ->route('admin.students.index', ['trashed' => 1])
            ->with('success', 'Student restored successfully.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->deleteUploadedFiles();
        $student->forceDelete();

        return redirect()
            ->route('admin.students.index', ['trashed' => 1])
            ->with('success', 'Student permanently deleted.');
    }
}
