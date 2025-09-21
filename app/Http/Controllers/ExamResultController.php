<?php

namespace App\Http\Controllers;

use App\Models\ExamResult;
use App\Models\Exam;
use App\Models\Student;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    public function index()
    {
        $results = ExamResult::with('exam', 'student')->paginate(20);
        return view('exams.exam_results.index', compact('results'));
    }

    public function create()
    {
        $exams = Exam::pluck('name', 'id');
        $students = Student::all();
        return view('exams.exam_results.create', compact('exams', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'subject' => 'required|string',
            'marks_obtained' => 'required|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
        ]);

        $percent = ($data['marks_obtained'] / $data['max_marks']) * 100;
        $data['grade'] = $percent >= 80 ? 'A' : ($percent >= 60 ? 'B' : ($percent >= 40 ? 'C' : 'F'));

        ExamResult::create($data);

        return redirect()->route('exam-results.index')->with('success', 'Result added successfully');
    }

    public function edit(ExamResult $examResult)
    {
        $exams = Exam::pluck('name', 'id');
        $students = Student::all();
        return view('exams.exam_results.edit', compact('examResult', 'exams', 'students'));
    }

    public function update(Request $request, ExamResult $examResult)
    {
        $data = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'subject' => 'required|string',
            'marks_obtained' => 'required|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
        ]);

        $percent = ($data['marks_obtained'] / $data['max_marks']) * 100;
        $data['grade'] = $percent >= 80 ? 'A' : ($percent >= 60 ? 'B' : ($percent >= 40 ? 'C' : 'F'));

        $examResult->update($data);

        return redirect()->route('exam-results.index')->with('success', 'Result updated successfully');
    }

    public function destroy(ExamResult $examResult)
    {
        $examResult->delete();

        return redirect()->route('exam-results.index')->with('success', 'Result deleted successfully');
    }
}
