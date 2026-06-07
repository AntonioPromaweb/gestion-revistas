@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-indigo-800">Magazines</h1>
    <a href="{{ route('revistas.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ New Magazine</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @foreach($revistas as $revista)
    <div class="bg-white rounded-xl shadow p-4">
        <img src="{{ asset('storage/' . $revista->portada) }}" class="w-full h-48 object-cover rounded mb-3">
        <h2 class="font-bold text-lg">{{ $revista->titulo }}</h2>
        <p class="text-gray-500 text-sm">{{ $revista->mes }}</p>
        <p class="text-gray-400 text-sm">{{ $revista->editorial->nombre }}</p>
        <div class="flex gap-2 mt-3">
            <a href="{{ route('revistas.show', $revista) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">View</a>
            <a href="{{ route('revistas.edit', $revista) }}" class="bg-yellow-400 text-white px-3 py-1 rounded text-sm">Edit</a>
            <form action="{{ route('revistas.destroy', $revista) }}" method="POST" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="bg-red-500 text-white px-3 py-1 rounded text-sm">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection