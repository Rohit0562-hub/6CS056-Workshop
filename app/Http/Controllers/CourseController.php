<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{

    public function index()
    {
        $courses = auth()->user()->role === 'admin' ? Course::all() : auth()->user()->courses;

        return view ('course.list', ['courses' => $courses]);
    }


    public function create()
    {
        return view ('course.create');
    }

    public function store(Request $request)
    {
        $course = auth()->user()->courses()->create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully');
    }

    public function search(Request $request) {
        $searchTerm = $request->input('search');

        $courses = auth()->user()->role === 'admin' ? Course::where('name', 'like', "%{$searchTerm}%")->get() :
            auth()->user()->courses()->where('name', 'like', "%{$searchTerm}%")->get();

        return response()->json(['html' => view('course.partials.results', ['courses' => $courses])->render()]);
    }

    private function rules(): array {
        return [
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:500',
        'duration' => 'required|integer|min:1',
        'fee'=> 'required|decimal:2',
        'difficulty'=> 'required|in:EASY,MEDIUM,HARD',
        'is_active'=> 'required|boolean',
        ];
    }

}