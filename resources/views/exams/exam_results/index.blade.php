@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Exam Results</h2>
  <a href="{{ route('exam-results.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Result</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Student</th>
      <th class="p-2">Exam</th>
      <th class="p-2">Subject</th>
      <th class="p-2">Marks Obtained</th>
      <th class="p-2">Max Marks</th>
      <th class="p-2">Grade</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($results as $result)
    <tr class="border-t">
      <td class="p-2">{{ $result->id }}</td>
      <td class="p-2">{{ optional($result->student)->first_name }} {{ optional($result->student)->last_name }}</td>
      <td class="p-2">{{ optional($result->exam)->name }}</td>
      <td class="p-2">{{ $result->subject }}</td>
      <td class="p-2">{{ $result->marks_obtained }}</td>
      <td class="p-2">{{ $result->max_marks }}</td>
      <td class="p-2">{{ $result->grade }}</td>
      <td class="p-2">
        <a href="{{ route('exam-results.show', $result) }}" class="text-blue-600 mr-2">View</a>
        <a href="{{ route('exam-results.edit', $result) }}" class="text-yellow-600 mr-2">Edit</a>
        <form action="{{ route('exam-results.destroy', $result) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">{{ $results->links() }}</div>
@endsection
