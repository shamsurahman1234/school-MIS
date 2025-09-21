@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Attendance</h2>
  <a href="{{ route('attendances.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Attendance</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Student</th>
      <th class="p-2">Date</th>
      <th class="p-2">Status</th>
      <th class="p-2">Remarks</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($attendances as $attendance)
      <tr class="border-t">
        <td class="p-2">{{ $attendance->id }}</td>
        <td class="p-2">
          {{ optional($attendance->student)->first_name }} {{ optional($attendance->student)->last_name }}
        </td>
        <td class="p-2">{{ $attendance->date }}</td>
        <td class="p-2">{{ $attendance->status }}</td>
        <td class="p-2">{{ $attendance->remarks }}</td>
        <td class="p-2 flex gap-2">
          <a href="{{ route('attendances.edit', $attendance->id) }}" class="text-blue-600 hover:underline">Edit</a>
          <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:underline">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" class="p-4 text-center text-gray-500">No attendance records found.</td>
      </tr>
    @endforelse
  </tbody>
</table>
@endsection
