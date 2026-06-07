@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold text-indigo-800 mb-4">New Magazine</h1>
<form action="{{ route('revistas.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="titulo" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Month</label>
        <input type="text" name="mes" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Publisher</label>
        <select name="editorial_id" class="w-full border rounded px-3 py-2" required>
            <option value="">-- Select --</option>
            @foreach($editoriales as $e)
                <option value="{{ $e->id }}">{{ $e->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Cover (image)</label>
        <input type="file" name="portada" accept="image/*" class="w-full border rounded px-3 py-2" required>
    </div>
    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Save</button>
    <a href="{{ route('revistas.index') }}" class="ml-3 text-gray-500 hover:underline">Cancel</a>
</form>
@endsection