@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Teachers</h2>
  <a href="{{ route('teachers.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Teacher</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Employee No</th>
      <th class="p-2">Name</th>
      <th class="p-2">Email</th>
      <th class="p-2">Phone</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($teachers as $teacher)
    <tr class="border-t">
      <td class="p-2">{{ $teacher->id }}</td>
      <td class="p-2">{{ $teacher->employee_number }}</td>
      <td class="p-2">{{ $teacher->first_name }} {{ $teacher->last_name }}</td>
      <td class="p-2">{{ $teacher->email }}</td>
      <td class="p-2">{{ $teacher->phone }}</td>
      <td class="p-2">
        <a href="{{ route('teachers.show', $teacher) }}" class="text-blue-600 mr-2">View</a>
        <a href="{{ route('teachers.edit', $teacher) }}" class="text-yellow-600 mr-2">Edit</a>
        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">{{ $teachers->links() }}</div>
@endsection
