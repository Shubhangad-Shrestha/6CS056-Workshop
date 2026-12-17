<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student page
    public function index()
    {
        return view('student.list');
    }

    // Get student data with search and pagination
    public function data(Request $request)
    {
        $search = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));

        $perPage = 10;

        $query = Student::query();

        // Search by name, email or phone
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Count matching students
        $total = $query->count();

        // Calculate total pages
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Make sure page number is valid
        $page = min($page, $lastPage);

        // Get students for current page
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id', 'name', 'email', 'phone', 'date_of_birth']);

        // Include calculated age in JSON
        $students->each(function ($student) {
            $student->append('age');
        });

        // Return student data as JSON
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Show the create form
    public function create()
    {
        return view('student.create');
    }

    // Save a new student
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Display one student
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    // Show the edit form
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    // Update a student
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student));

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Reusable student validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
