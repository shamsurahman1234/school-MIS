@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Teacher Details</h2>

<div class="bg-white p-6 rounded shadow-md space-y-2">
    <p><strong>Employee Number:</strong> {{ $teacher->employee_number }}</p>
    <p><strong>Name:</strong> {{ $teacher->first_name }} {{ $teacher->last_name }}</p>
    <p><strong>Email:</strong> {{ $teacher->email }}</p>
    <p><strong>Phone:</strong> {{ $teacher->phone }}</p>
    <p><strong>Address:</strong> {{ $teacher->address }}</p>
</div>
@endsection
