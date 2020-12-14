<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Metodo que retorna el home o pagina inicial.
     */
    public function index()
    {
        $title = 'Inicio';
        return view('home.index', compact('title'));
    }
}
