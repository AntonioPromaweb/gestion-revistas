@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-indigo-800">Publishers</h1>
    <a href="{{ route('editoriales.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">+ New Publisher</a>
</div>
<table class="w-full bg-white rounded-xl shadow overflow-hidden">
    <thead class="bg-indigo-100">
        <tr>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Country</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($editoriales as $editorial)
        <tr class="border-t">
            <td class="px-4 py-2">{{ $editorial->nombre }}</td>
            <td class="px-4 py-2">{{ $editorial->pais }}</td>
            <td class="px-4 py-2 flex gap-2 justify-center">
                <a href="{{ route('editoriales.edit', $editorial) }}" class="bg-yellow-400 text-white px-3 py-1 rounded text-sm">Edit</a>
                <form action="{{ route('editoriales.destroy', $editorial) }}" method="POST" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded text-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection