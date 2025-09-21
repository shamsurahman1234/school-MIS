@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-2xl font-bold">Classes</h2>
  <a href="{{ route('classes.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Add Class</a>
</div>

<table class="min-w-full bg-white shadow rounded">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-2">#</th>
      <th class="p-2">Name</th>
      <th class="p-2">Code</th>
      <th class="p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($classes as $class)
    <tr class="border-t">
      <td class="p-2">{{ $class->id }}</td>
      <td class="p-2">{{ $class->name }}</td>
      <td class="p-2">{{ $class->code }}</td>
      <td class="p-2">
        <a href="{{ route('classes.show', $class) }}" class="text-blue-600 mr-2">View</a>
        <a href="{{ route('classes.edit', $class) }}" class="text-yellow-600 mr-2">Edit</a>
        <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">{{ $classes->links() }}</div>
@endsection
