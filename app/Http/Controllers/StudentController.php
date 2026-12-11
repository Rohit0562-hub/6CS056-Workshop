<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index() {
        return view('student.list');

    }

    public function show(Student $student) {

        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function create() {
        return view ('student.create');
    }

    public function store(Request $request) {
        $student = Student::create($request->validate($this->rules()));

        return redirect()->route('students.index')->with('success', "Student {$student->name} created successfully");
    }

    public function edit(Student $student) {

        return view('student.edit', [
            'student' => $student,
        ]);
    } 

    public function update(Request $request, Student $student) {

        $student->update($request->validate($this->rules($student)));

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully');

    }

    public function destroy(Student $student) {

        $student->delete();

        return redirect()->route('students.index')->with('sucess', 'Student Deleted Successfully.');
    }

    public function data(Request $request) {
        $searchTerm = $request->input('search');

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 5;
        
        $query = Student::query();

        if ($searchTerm) {
            $query->where('name', 'like', "%{$searchTerm}%");
        }

        $students = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'students' => $students,
            'pagination' => [
                'current_page' => $students->currentPage(),
                'per_page' => $perPage,
                'total' => $students->total(),
                'last_page' => $students->lastPage(),
            ],
            'html' => view('student.partials.results', ['students' => $students])->render(),
        ]);
    }

    private function rules(?Student $student = null): array {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }

}