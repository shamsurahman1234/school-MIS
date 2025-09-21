@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add Attendance</h2>

<form action="{{ route('attendances.store') }}" method="POST" class="bg-white p-6 rounded shadow-md max-w-md">
    @csrf

    <!-- Student Selection -->
    <div class="mb-4">
        <label for="student_id" class="block font-medium text-gray-700 mb-1">Student</label>
        <select name="student_id" id="student_id" class="w-full border border-gray-300 p-2 rounded" required>
            <option value="">-- Select Student --</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->student_number ?? '' }} - {{ $student->first_name }} {{ $student->last_name }}
                </option>
            @endforeach
        </select>
        @error('student_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Date -->
    <div class="mb-4">
        <label for="date" class="block font-medium text-gray-700 mb-1">Date</label>
        <input type="date" name="date" id="date" class="w-full border border-gray-300 p-2 rounded" value="{{ old('date') }}" required>
        @error('date')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status -->
    <div class="mb-4">
        <label for="status" class="block font-medium text-gray-700 mb-1">Status</label>
        <select name="status" id="status" class="w-full border border-gray-300 p-2 rounded" required>
            <option value="">-- Select Status --</option>
            @foreach(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'] as $key => $label)
                <option value="{{ $key }}" {{ old('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Remarks -->
    <div class="mb-4">
        <label for="remarks" class="block font-medium text-gray-700 mb-1">Remarks (optional)</label>
        <textarea name="remarks" id="remarks" rows="3" class="w-full border border-gray-300 p-2 rounded">{{ old('remarks') }}</textarea>
        @error('remarks')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Submit -->
    <div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Attendance
        </button>
    </div>
</form>
@endsection
