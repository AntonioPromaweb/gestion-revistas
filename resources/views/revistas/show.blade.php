@extends('layouts.app')
@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-md">
    <img src="{{ asset('storage/' . $revista->portada) }}" class="w-full h-64 object-cover rounded mb-4">
    <h1 class="text-2xl font-bold">{{ $revista->titulo }}</h1>
    <p class="text-gray-500">Month: {{ $revista->mes }}</p>
    <p class="text-gray-500">Publisher: {{ $revista->editorial->nombre }} ({{ $revista->editorial->pais }})</p>
    <a href="{{ route('revistas.index') }}" class="mt-4 inline-block text-indigo-600 hover:underline">← Back</a>
</div>
@endsection