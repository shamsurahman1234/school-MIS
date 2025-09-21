@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Exam Details</h2>

<div class="bg-white p-6 rounded shadow-md space-y-2">
    <p><strong>Name:</strong> {{ $exam->name }}</p>
    <p><strong>Class:</strong> {{ optional($exam->class)->name }}</p>
    <p><strong>Start Date:</strong> {{ $exam->start_date }}</p>
    <p><strong>End Date:</strong> {{ $exam->end_date }}</p>
</div>
@endsection
