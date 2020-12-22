<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Metodo que retorna la pagina de login.
     */
    public function login()
    {
        $title = 'Inicio';
        return view('dashboard.login', compact('title'));
    }
}
