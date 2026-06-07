<?php

namespace App\Http\Controllers;

use App\Models\Revista;
use App\Models\Editorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RevistaController extends Controller
{
    public function index()
    {
        $revistas = Revista::with('editorial')->get();
        return view('revistas.index', compact('revistas'));
    }

    public function create()
    {
        $editoriales = Editorial::all();
        return view('revistas.create', compact('editoriales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'mes'          => 'required|string|max:50',
            'portada'      => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'editorial_id' => 'required|exists:editoriales,id',
        ]);

        $path = $request->file('portada')->store('portadas', 'public');

        Revista::create([
            'titulo'       => $request->titulo,
            'mes'          => $request->mes,
            'portada'      => $path,
            'editorial_id' => $request->editorial_id,
        ]);

        return redirect()->route('revistas.index')->with('success', 'Magazine created.');
    }

    public function edit(Revista $revista)
    {
        $editoriales = Editorial::all();
        return view('revistas.edit', compact('revista', 'editoriales'));
    }

    public function update(Request $request, Revista $revista)
    {
        $request->validate([
            'titulo'       => 'required|string|max:255',
            'mes'          => 'required|string|max:50',
            'portada'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'editorial_id' => 'required|exists:editoriales,id',
        ]);

        $data = $request->only(['titulo', 'mes', 'editorial_id']);

        if ($request->hasFile('portada')) {
            Storage::disk('public')->delete($revista->portada);
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $revista->update($data);
        return redirect()->route('revistas.index')->with('success', 'Magazine updated.');
    }

    public function destroy(Revista $revista)
    {
        Storage::disk('public')->delete($revista->portada);
        $revista->delete();
        return redirect()->route('revistas.index')->with('success', 'Magazine deleted.');
    }

    public function show(Revista $revista)
    {
        return view('revistas.show', compact('revista'));
    }
}