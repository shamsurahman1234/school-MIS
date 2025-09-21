@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Students</h2>
  <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Student</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Student No</th>
      <th class="p-2">Name</th>
      <th class="p-2">Class</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($students as $student)
    <tr class="border-t">
      <td class="p-2">{{ $student->id }}</td>
      <td class="p-2">{{ $student->student_number }}</td>
      <td class="p-2">{{ $student->first_name }} {{ $student->last_name }}</td>
      <td class="p-2">{{ optional($student->class)->name }}</td>
      <td class="p-2">
        <a href="#" class="text-blue-600 mr-2">View</a>
        <a href="#" class="text-yellow-600 mr-2">Edit</a>
        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>


