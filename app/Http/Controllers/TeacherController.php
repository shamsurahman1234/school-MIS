<?php
namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(){ $teachers = Teacher::paginate(15); return view('teachers.index', compact('teachers')); }
    public function create(){ return view('teachers.create'); }
    public function store(Request $request){
        $data = $request->validate(['employee_number'=>'required|unique:teachers,employee_number','first_name'=>'required']);
        Teacher::create($data); return redirect()->route('teachers.index')->with('success','Teacher created');
    }
    public function show(Teacher $teacher){ return view('teachers.show', compact('teacher')); }
    public function edit(Teacher $teacher){ return view('teachers.edit', compact('teacher')); }
    public function update(Request $request, Teacher $teacher){
        $data = $request->validate(['employee_number'=>'required|unique:teachers,employee_number,' . $teacher->id,'first_name'=>'required']);
        $teacher->update($data); return redirect()->route('teachers.index')->with('success','Teacher updated');
    }
    public function destroy(Teacher $teacher){ $teacher->delete(); return redirect()->route('teachers.index')->with('success','Teacher deleted'); }
}
