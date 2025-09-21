<?php
namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(){ $classes = SchoolClass::paginate(15); return view('classes.index', compact('classes')); }
    public function create(){ return view('classes.create'); }
    public function store(Request $request){ $data = $request->validate(['name'=>'required']); SchoolClass::create($data); return redirect()->route('classes.index')->with('success','Class created'); }
    public function show(SchoolClass $class){ return view('classes.show', compact('class')); }
    public function edit(SchoolClass $class){ return view('classes.edit', compact('class')); }
    public function update(Request $request, SchoolClass $class){ $data = $request->validate(['name'=>'required']); $class->update($data); return redirect()->route('classes.index')->with('success','Class updated'); }
    public function destroy(SchoolClass $class){ $class->delete(); return redirect()->route('classes.index')->with('success','Class deleted'); }
}
