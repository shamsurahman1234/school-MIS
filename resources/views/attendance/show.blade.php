@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Attendance Details</h2>

<div class="bg-white p-6 rounded shadow-md space-y-2">
    <p><strong>Student:</strong> {{ optional($attendance->student)->first_name }} {{ optional($attendance->student)->last_name }}</p>
    <p><strong>Date:</strong> {{ $attendance->date }}</p>
    <p><strong>Status:</strong> {{ $attendance->status }}</p>
    <p><strong>Remarks:</strong> {{ $attendance->remarks }}</p>
</div>
@endsection
