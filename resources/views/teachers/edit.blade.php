@extends('layouts.app')
@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Teacher</h2>

<form action="{{ route('teachers.update', $teacher) }}" method="POST" class="bg-white p-6 rounded shadow-md">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label>Employee Number</label>
        <input type="text" name="employee_number" value="{{ old('employee_number',$teacher->employee_number) }}" class="w-full border p-2 rounded">
        @error('employee_number')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>
    <div class="mb-4">
        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name',$teacher->first_name) }}" class="w-full border p-2 rounded">
        @error('first_name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>
    <div class="mb-4">
        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name',$teacher->last_name) }}" class="w-full border p-2 rounded">
        @error('last_name')<span class="text-red-500">{{ $message }}</span>@enderror
    </div>
    <div class="mb-4">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email',$teacher->email) }}" class="w-full border p-2 rounded">
    </div>
    <div class="mb-4">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone',$teacher->phone) }}" class="w-full border p-2 rounded">
    </div>
    <div class="mb-4">
        <label>Address</label>
        <textarea name="address" class="w-full border p-2 rounded">{{ old('address',$teacher->address) }}</textarea>
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
