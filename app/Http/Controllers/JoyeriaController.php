<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\PiezaDestacada;
use App\Models\SobreNosotros;


class JoyeriaController extends Controller
{
    // No aplicamos middleware auth para que sea público
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        // Trae todos los banners de la base de datos
        $banners = Banner::all();
        $piezas = PiezaDestacada::all();
        $sobre = SobreNosotros::first(); 


        // Retorna la vista joyeria/index.blade.php con los banners
        return view('joyeria.index', compact('banners', 'piezas', 'sobre'));
    }

    // Página principal móvil
    public function indexMovil()
    {
        $banners = Banner::all();
        $piezas = PiezaDestacada::all();
        $sobre = SobreNosotros::first(); 

        return view('joyeria.views-movil.index', compact('banners', 'piezas', 'sobre'));
    }
}
