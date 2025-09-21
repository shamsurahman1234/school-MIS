@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Exam</h2>

<form action="{{ route('exams.update', $exam) }}" method="POST" class="bg-white p-6 rounded shadow-md">
    @csrf @method('PUT')
    <div class="mb-4">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name',$exam->name) }}" class="w-full border p-2 rounded">
        @error('name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label>Class</label>
        <select name="class_id" class="w-full border p-2 rounded">
            <option value="">--Select Class--</option>
            @foreach($classes as $id => $name)
                <option value="{{ $id }}" {{ old('class_id',$exam->class_id)==$id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        @error('class_id')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label>Start Date</label>
        <input type="date" name="start_date" value="{{ old('start_date',$exam->start_date) }}" class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label>End Date</label>
        <input type="date" name="end_date" value="{{ old('end_date',$exam->end_date) }}" class="w-full border p-2 rounded">
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
