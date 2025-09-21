<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = Student::with('class')->paginate(15);
        return view('students.index', compact('students'));
    }

    public function create() {
        $classes = SchoolClass::pluck('name','id');
        return view('students.create', compact('classes'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'student_number' => 'required|unique:students,student_number',
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'gender' => 'nullable',
            'date_of_birth' => 'nullable|date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        Student::create($data);
        return redirect()->route('students.index')->with('success','Student created');
    }

    public function show(Student $student) {
        $student->load('class','attendances','examResults');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student) {
        $classes = SchoolClass::pluck('name','id');
        return view('students.edit', compact('student','classes'));
    }

    public function update(Request $request, Student $student) {
        $data = $request->validate([
            'student_number' => 'required|unique:students,student_number,' . $student->id,
            'first_name' => 'required|string',
            'last_name' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $student->update($data);
        return redirect()->view('students.index')->with('success','Student updated');
    }

    public function destroy(Student $student) {
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted');
    }
}
