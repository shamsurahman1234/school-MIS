@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Exams</h2>
  <a href="{{ route('exams.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Exam</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Name</th>
      <th class="p-2">Class</th>
      <th class="p-2">Start Date</th>
      <th class="p-2">End Date</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($exams as $exam)
    <tr class="border-t">
      <td class="p-2">{{ $exam->id }}</td>
      <td class="p-2">{{ $exam->name }}</td>
      <td class="p-2">{{ optional($exam->class)->name }}</td>
      <td class="p-2">{{ $exam->start_date }}</td>
      <td class="p-2">{{ $exam->end_date }}</td>
      <td class="p-2">
        <a href="{{ route('exams.show', $exam) }}" class="text-blue-600 mr-2">View</a>
        <a href="{{ route('exams.edit', $exam) }}" class="text-yellow-600 mr-2">Edit</a>
        <form action="{{ route('exams.destroy', $exam) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">{{ $exams->links() }}</div>
@endsection
