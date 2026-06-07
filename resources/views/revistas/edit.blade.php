@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold text-indigo-800 mb-4">Edit Magazine</h1>
<form action="{{ route('revistas.update', $revista) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf @method('PUT')
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="titulo" value="{{ $revista->titulo }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Month</label>
        <input type="text" name="mes" value="{{ $revista->mes }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Publisher</label>
        <select name="editorial_id" class="w-full border rounded px-3 py-2" required>
            @foreach($editoriales as $e)
                <option value="{{ $e->id }}" {{ $revista->editorial_id == $e->id ? 'selected' : '' }}>{{ $e->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Current Cover</label>
        <img src="{{ asset('storage/' . $revista->portada) }}" class="h-24 rounded mb-2">
        <input type="file" name="portada" accept="image/*" class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-400">Leave empty to keep current image</p>
    </div>
    <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600">Update</button>
    <a href="{{ route('revistas.index') }}" class="ml-3 text-gray-500 hover:underline">Cancel</a>
</form>
@endsection