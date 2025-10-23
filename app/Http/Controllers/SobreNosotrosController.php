<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SobreNosotros;
use Illuminate\Support\Facades\Storage;

class SobreNosotrosController extends Controller
{
    // Solo admins pueden editar
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar el formulario de edición
     */
    public function edit()
    {
        // Trae el primer registro o null
        $sobre = SobreNosotros::first();

        return view('admin.sobre.edit', compact('sobre'));
    }

    /**
     * Actualizar o crear el registro
     */
    public function update(Request $request)
    {
        $sobre = SobreNosotros::first();

        $data = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048',
        ]);

        // Manejo de la imagen
        if ($request->hasFile('imagen')) {
            // Borrar imagen anterior solo si existe
            if ($sobre && $sobre->imagen) {
                Storage::disk('public')->delete($sobre->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('sobre', 'public');
        }

        // Actualizar o crear
        if ($sobre) {
            $sobre->update($data);
        } else {
            SobreNosotros::create($data);
        }

        return redirect()->route('sobre.edit')->with('success', 'Sección Sobre Nosotros actualizada correctamente.');
    }
}

