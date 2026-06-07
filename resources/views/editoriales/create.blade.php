@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold text-indigo-800 mb-4">New Publisher</h1>
<form action="{{ route('editoriales.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Name</label>
        <input type="text" name="nombre" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Country</label>
        <input type="text" name="pais" class="w-full border rounded px-3 py-2" required>
    </div>
    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Save</button>
    <a href="{{ route('editoriales.index') }}" class="ml-3 text-gray-500 hover:underline">Cancel</a>
</form>
@endsection