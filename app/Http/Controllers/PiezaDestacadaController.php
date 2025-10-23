<?php

namespace App\Http\Controllers;

use App\Models\PiezaDestacada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PiezaDestacadaController extends Controller
{
    public function index()
    {
        $piezas = PiezaDestacada::all();
        return view('piezas_destacadas.index', compact('piezas'));
    }

    public function create()
    {
        return view('piezas_destacadas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'imagen' => 'required|image|max:2048',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric',
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('piezas', 'public');
        }

        PiezaDestacada::create($data);
        return redirect()->route('pieza-destacadas.index')->with('success', 'Pieza destacada creada correctamente.');
    }

    public function edit(PiezaDestacada $piezaDestacada)
    {
        return view('piezas_destacadas.edit', compact('piezaDestacada'));
    }

    public function update(Request $request, PiezaDestacada $piezaDestacada)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'imagen' => 'nullable|image|max:2048',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric',
        ]);

        if ($request->hasFile('imagen')) {
            if ($piezaDestacada->imagen) {
                Storage::disk('public')->delete($piezaDestacada->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('piezas', 'public');
        }

        $piezaDestacada->update($data);
        return redirect()->route('pieza-destacadas.index')->with('success', 'Pieza destacada actualizada correctamente.');
    }

    public function destroy(PiezaDestacada $piezaDestacada)
    {
        if ($piezaDestacada->imagen) {
            Storage::disk('public')->delete($piezaDestacada->imagen);
        }
        $piezaDestacada->delete();
        return redirect()->route('pieza-destacadas.index')->with('success', 'Pieza destacada eliminada correctamente.');
    }
}
