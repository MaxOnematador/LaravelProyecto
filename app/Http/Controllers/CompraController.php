<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Compra;

class CompraController extends Controller
{
    // Escritorio
    public function index()
    {
        $compras = Compra::where('user_id', Auth::id())->get();
        return view('joyeria.miscompras', compact('compras'));
    }

    // Móvil
    public function indexMovil()
    {
        $compras = Compra::where('user_id', Auth::id())->get();
        return view('joyeria.views-movil.miscompras', compact('compras'));
    }
}
