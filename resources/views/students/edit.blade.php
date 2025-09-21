@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Student</h2>

<form action="{{ route('students.update', $student) }}" method="POST" class="bg-white p-6 rounded shadow-md">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Student Number</label>
        <input type="text" name="student_number" value="{{ old('student_number',$student->student_number) }}" class="w-full border p-2 rounded">
        @error('student_number')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name',$student->first_name) }}" class="w-full border p-2 rounded">
        @error('first_name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name',$student->last_name) }}" class="w-full border p-2 rounded">
        @error('last_name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Class</label>
        <select name="class_id" class="w-full border p-2 rounded">
            <option value="">--Select Class--</option>
            @foreach($classes as $id => $name)
                <option value="{{ $id }}" {{ old('class_id',$student->class_id)==$id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        @error('class_id')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
