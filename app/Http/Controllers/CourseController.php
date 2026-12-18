<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $request->user()->courses;
        }

        return view('course.list', compact('courses'));
    }

    // Search courses
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        if ($request->user()->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $request->user()->courses();
        }

        $courses = $query->where('name', 'like', '%' . $search . '%')->get();

        return response()->json($courses);
    }

    // Show create form
    public function create()
    {
        return view('course.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $validated['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display one course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update a course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Reusable course validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'boolean',
        ];
    }
}
