<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StudentStoreRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = Student::latest()->paginate(15);
        return view('students.index', compact('students'));
    }

    public function create() {
        return view('students.create');
    }

    public function store(StudentStoreRequest $request) {
        $student = Student::create($request->validated());
        return redirect()->route('students.show', $student)->with('ok', 'Étudiant créé.');
    }

    public function show(Student $student) {
        $student->load(['enrollments.level','needs']);
        return view('students.show', compact('student'));
    }
}
