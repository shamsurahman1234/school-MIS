<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    { 
        $attendances = Attendance::with('student')->orderBy('date', 'desc')->paginate(20); 
        return view('attendance.index', compact('attendances'));
    }

    public function create()
    {
        // Return full student models, not plucked strings
        $students = Student::all(); 
        return view('attendance.create', compact('students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['student_id' => $data['student_id'], 'date' => $data['date']],
            $data
        );

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded');
    }

    public function edit(Attendance $attendance)
    {
        // Same here, pass full models
        $students = Student::all();
        return view('attendance.edit', compact('attendance', 'students'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        $attendance->update($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Attendance deleted');
    }
}
