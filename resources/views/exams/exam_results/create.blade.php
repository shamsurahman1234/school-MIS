@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Add Exam Result</h2>

<form action="{{ route('exam-results.store') }}" method="POST" class="bg-white p-6 rounded shadow-md w-full max-w-xl">
  @csrf

  <!-- Exam Selection -->
  <div class="mb-4">
    <label for="exam_id" class="block text-gray-700 font-medium mb-2">Exam</label>
    <select name="exam_id" id="exam_id" class="w-full border border-gray-300 p-2 rounded" required>
      <option value="">-- Select Exam --</option>
      @foreach($exams as $id => $name)
        <option value="{{ $id }}" {{ old('exam_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
      @endforeach
    </select>
    @error('exam_id')
      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- Student Selection -->
  <div class="mb-4">
    <label for="student_id" class="block text-gray-700 font-medium mb-2">Student</label>
    <select name="student_id" id="student_id" class="w-full border border-gray-300 p-2 rounded" required>
      <option value="">-- Select Student --</option>
      @foreach($students as $student)
        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
          {{ $student->student_number }} - {{ $student->first_name }} {{ $student->last_name }}
        </option>
      @endforeach
    </select>
    @error('student_id')
      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- Subject -->
  <div class="mb-4">
    <label for="subject" class="block text-gray-700 font-medium mb-2">Subject</label>
    <input type="text" name="subject" id="subject" class="w-full border border-gray-300 p-2 rounded" value="{{ old('subject') }}" required>
    @error('subject')
      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- Marks Obtained -->
  <div class="mb-4">
    <label for="marks_obtained" class="block text-gray-700 font-medium mb-2">Marks Obtained</label>
    <input type="number" name="marks_obtained" id="marks_obtained" class="w-full border border-gray-300 p-2 rounded" min="0" value="{{ old('marks_obtained') }}" required>
    @error('marks_obtained')
      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- Max Marks -->
  <div class="mb-4">
    <label for="max_marks" class="block text-gray-700 font-medium mb-2">Max Marks</label>
    <input type="number" name="max_marks" id="max_marks" class="w-full border border-gray-300 p-2 rounded" min="1" value="{{ old('max_marks') }}" required>
    @error('max_marks')
      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- Submit -->
  <div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      Save Result
    </button>
  </div>
</form>
@endsection
