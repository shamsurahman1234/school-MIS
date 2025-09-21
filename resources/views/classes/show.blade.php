@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Class Details</h2>

<div class="bg-white p-6 rounded shadow-md space-y-2">
    <p><strong>Name:</strong> {{ $class->name }}</p>
    <p><strong>Code:</strong> {{ $class->code }}</p>
</div>
@endsection

