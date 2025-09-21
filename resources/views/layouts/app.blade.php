<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>School MIS</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<nav class="bg-white shadow p-4">
  <div class="container mx-auto flex gap-4">
    <a href="{{ route('students.index') }}" class="font-bold">Students</a>
    <a href="{{ route('teachers.index') }}">Teachers</a>
    <a href="{{ route('classes.index') }}">Classes</a>
    <a href="{{ route('exams.index') }}">Exams</a>
    <a href="{{ route('exam-results.index') }}">Results</a>
    <a href="{{ route('attendances.index') }}">Attendance</a>
  </div>
</nav>

<div class="container mx-auto py-8">
  @if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-2 rounded mb-4">
      {{ session('success') }}
    </div>
  @endif

  @yield('content')
</div>

</body>
</html>
