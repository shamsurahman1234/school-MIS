@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Add Class</h2>

<form action="{{ route('classes.store') }}" method="POST" class="bg-white p-6 rounded shadow-md">
    @csrf
    <div class="mb-4">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2 rounded">
        @error('name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>
    <div class="mb-4">
        <label>Code</label>
        <input type="text" name="code" value="{{ old('code') }}" class="w-full border p-2 rounded">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
