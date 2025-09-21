<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(){ $exams = Exam::with('class')->paginate(15); return view('exams.index', compact('exams')); }
    public function create(){ $classes = SchoolClass::pluck('name','id'); return view('exams.create', compact('classes')); }
    public function store(Request $request){ $data = $request->validate(['name'=>'required','class_id'=>'nullable|exists:classes,id','start_date'=>'nullable|date','end_date'=>'nullable|date']); Exam::create($data); return redirect()->route('exams.index')->with('success','Exam created'); }
    public function show(Exam $exam){ $exam->load('results.student'); return view('exams.show', compact('exam')); }
    public function edit(Exam $exam){ $classes = SchoolClass::pluck('name','id'); return view('exams.edit', compact('exam','classes')); }
    public function update(Request $request, Exam $exam){ $data = $request->validate(['name'=>'required','class_id'=>'nullable|exists:classes,id']); $exam->update($data); return redirect()->route('exams.index')->with('success','Exam updated'); }
    public function destroy(Exam $exam){ $exam->delete(); return redirect()->route('exams.index')->with('success','Exam deleted'); }
}
