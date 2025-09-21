@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Attendance</h2>

<form action="{{ route('attendances.update', $attendance) }}" method="POST" class="bg-white p-6 rounded shadow-md">
    @csrf @method('PUT')
    <div class="mb-4">
        <label>Student</label>
        <select name="student_id" class="w-full border p-2 rounded">
            @foreach($students as $id => $name)
                <option value="{{ $id }}" {{ old('student_id', $attendance->student_id)==$id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        @error('student_id')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label>Date</label>
        <input type="date" name="date" value="{{ old('date',$attendance->date) }}" class="w-full border p-2 rounded">
        @error('date')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label>Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="Present" {{ old('status',$attendance->status)=='Present' ? 'selected' : '' }}>Present</option>
            <option value="Absent" {{ old('status',$attendance->status)=='Absent' ? 'selected' : '' }}>Absent</option>
            <option value="Leave" {{ old('status',$attendance->status)=='Leave' ? 'selected' : '' }}>Leave</option>
        </select>
        @error('status')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>

    <div class="mb-4">
        <label>Remarks</label>
        <textarea name="remarks" class="w-full border p-2 rounded">{{ old('remarks',$attendance->remarks) }}</textarea>
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
