<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::all();
        return view('banners.index', compact('banners'));
    }

    public function create()
    {
        return view('banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'imagen' => 'required|image|max:2048',
            'link'   => 'nullable|url',
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('banners', 'public');
        }

        Banner::create($data);
        return redirect()->route('banners.index')->with('success', 'Banner creado correctamente.');
    }

    public function edit(Banner $banner)
    {
        return view('banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'imagen' => 'nullable|image|max:2048',
            'link'   => 'nullable|url',
        ]);

        if ($request->hasFile('imagen')) {
            // Elimina la imagen anterior si existe
            if ($banner->imagen) {
                Storage::disk('public')->delete($banner->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('banners', 'public');
        }

        $banner->update($data);
        return redirect()->route('banners.index')->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->imagen) {
            Storage::disk('public')->delete($banner->imagen);
        }
        $banner->delete();
        return redirect()->route('banners.index')->with('success', 'Banner eliminado correctamente.');
    }
}
