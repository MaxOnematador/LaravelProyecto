<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;

class HomeController extends Controller
{
    // Quita el middleware, o comenta esta línea
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $banners = Banner::all(); // Trae todos los banners
        return view('home', compact('banners'));
    }
}
