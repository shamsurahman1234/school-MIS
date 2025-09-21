@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Student Details</h2>

<div class="bg-white p-6 rounded shadow-md">
    <p><strong>Student Number:</strong> {{ $student->student_number }}</p>
    <p><strong>Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</p>
    <p><strong>Class:</strong> {{ optional($student->class)->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
</div>
@endsection

